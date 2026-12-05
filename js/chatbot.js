(function () {
    'use strict';

    if (typeof BBChat === 'undefined') return;

    var toggle = document.getElementById('bb-chat-toggle');
    var panel = document.getElementById('bb-chat-panel');
    var log = document.getElementById('bb-chat-log');
    var quick = document.getElementById('bb-chat-quick');
    var form = document.getElementById('bb-chat-form');
    var input = document.getElementById('bb-chat-input');
    var root = document.getElementById('bb-chat');
    var expandBtn = document.getElementById('bb-chat-expand');
    var backdrop = document.getElementById('bb-chat-backdrop');
    if (!toggle || !panel || !log || !form || !input) return;

    var history = [];
    var busy = false;
    var started = false;

    // Profanity escalation: 3 offenses within 10 minutes -> 3-minute pause.
    var OFFENSE_KEY = 'bb-chat-offense';
    var OFFENSE_WINDOW = 10 * 60 * 1000;
    var MUTE_MS = 3 * 60 * 1000;
    var muteTimer = null;

    function getOffense() {
        try { return JSON.parse(localStorage.getItem(OFFENSE_KEY)) || {}; }
        catch (e) { return {}; }
    }

    function saveOffense(o) {
        try { localStorage.setItem(OFFENSE_KEY, JSON.stringify(o)); } catch (e) { /* ignore */ }
    }

    function setMuted(until) {
        var remaining = until - Date.now();
        var sendBtn = form.querySelector('button[type="submit"]');

        if (remaining <= 0) {
            input.disabled = false;
            if (sendBtn) sendBtn.disabled = false;
            input.placeholder = 'Type your message…';
            return;
        }

        input.disabled = true;
        if (sendBtn) sendBtn.disabled = true;
        input.placeholder = 'Chat paused for a few minutes…';

        if (muteTimer) clearTimeout(muteTimer);
        muteTimer = setTimeout(function () {
            input.disabled = false;
            if (sendBtn) sendBtn.disabled = false;
            input.placeholder = 'Type your message…';

            var o = getOffense();
            o.until = 0;
            o.count = 0;
            saveOffense(o);

            if (!panel.hidden) input.focus();
        }, remaining);
    }

    // Grow the textarea with its content, up to the CSS max-height.
    function autoGrow() {
        if (!input || input.tagName !== 'TEXTAREA') return;
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight + 2, 120) + 'px';
    }

    // On phones/tablets the Enter key should insert a new line (the on-screen
    // keyboard has no reliable Shift+Enter), so sending is done with the button.
    function isMobileInput() {
        if (!window.matchMedia) return false;
        return window.matchMedia('(pointer: coarse)').matches
            || window.matchMedia('(max-width: 600px)').matches;
    }

    // Greeting based on the visitor's own clock
    function getGreeting() {
        var h = new Date().getHours();
        if (h >= 5 && h < 12) return 'Good morning';
        if (h >= 12 && h < 18) return 'Good afternoon';
        return 'Good evening';
    }

    // Turns http(s):// and www. links inside text into real clickable links.
    // Built with text nodes + createElement (never innerHTML), so it stays safe.
    function appendWithLinks(el, text) {
        var re = /(https?:\/\/[^\s<>"']+|www\.[^\s<>"']+)/gi;
        var last = 0;
        var m;

        while ((m = re.exec(text)) !== null) {
            var url = m[0];
            var trail = '';

            // keep punctuation at the end of a sentence outside the link
            var punct = url.match(/[.,;:!?)\]]+$/);
            if (punct) {
                trail = punct[0];
                url = url.slice(0, -trail.length);
            }

            if (m.index > last) {
                el.appendChild(document.createTextNode(text.slice(last, m.index)));
            }

            var a = document.createElement('a');
            a.href = /^www\./i.test(url) ? 'https://' + url : url;
            a.textContent = url;
            a.className = 'bb-link';
            a.target = '_blank';
            a.rel = 'noopener noreferrer';
            el.appendChild(a);

            if (trail) {
                el.appendChild(document.createTextNode(trail));
            }
            last = m.index + m[0].length;
        }

        if (last < text.length) {
            el.appendChild(document.createTextNode(text.slice(last)));
        }
    }

    function scrollDown() {
        log.scrollTop = log.scrollHeight;
    }

    function appendLinks(el, links) {
        if (!links || !links.length) return;

        var wrap = document.createElement('div');
        wrap.className = 'bb-msg-links';
        links.forEach(function (l) {
            var a = document.createElement('a');
            a.href = l.url;
            a.textContent = l.label;
            wrap.appendChild(a);
        });
        el.appendChild(wrap);
    }

    // Reveal a bot reply as if it is being typed.
    function typeInto(el, text, links) {
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (reduce || !window.requestAnimationFrame || !text) {
            appendWithLinks(el, text);
            appendLinks(el, links);
            return;
        }

        el.classList.add('is-typing');

        var node = document.createTextNode('');
        el.appendChild(node);

        // Long answers still finish quickly: ~12ms per character,
        // kept between 0.4s and 1.6s.
        var duration = Math.min(1600, Math.max(400, text.length * 12));
        var start = null;
        var shown = 0;

        function step(now) {
            if (start === null) start = now;

            var p = Math.min((now - start) / duration, 1);
            var chars = Math.floor(text.length * p);

            if (chars !== shown) {
                shown = chars;
                node.nodeValue = text.slice(0, chars);
                scrollDown();
            }

            if (p < 1) {
                window.requestAnimationFrame(step);
            } else {
                // Done: swap the plain text for the final version with clickable links.
                el.classList.remove('is-typing');
                el.textContent = '';
                appendWithLinks(el, text);
                appendLinks(el, links);
                scrollDown();
            }
        }

        window.requestAnimationFrame(step);
    }

    function makeAvatar() {
        var avatar = document.createElement('span');
        avatar.className = 'bb-avatar';
        avatar.setAttribute('aria-hidden', 'true');
        // Virtual-assistant icon (robot head) instead of the company logo.
        avatar.innerHTML =
            '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" ' +
            'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' +
            '<rect x="4" y="8" width="16" height="12" rx="4" />' +
            '<path d="M12 8V4" />' +
            '<circle cx="12" cy="3" r="1.4" fill="currentColor" stroke="none" />' +
            '<circle cx="9" cy="14" r="1.3" fill="currentColor" stroke="none" />' +
            '<circle cx="15" cy="14" r="1.3" fill="currentColor" stroke="none" />' +
            '<path d="M9.5 17.5h5" />' +
            '</svg>';
        return avatar;
    }

    function addMessage(text, who, links, animate) {
        var el = document.createElement('div');
        el.className = 'bb-msg bb-msg-' + who;

        if (who === 'bot') {
            if (animate) {
                typeInto(el, text, links);
            } else {
                appendWithLinks(el, text); // clickable links, still safe from HTML injection
                appendLinks(el, links);
            }
        } else {
            el.textContent = text; // textContent = safe from HTML injection
        }

        // Assistant messages get an avatar; visitor messages do not.
        if (who === 'bot') {
            var row = document.createElement('div');
            row.className = 'bb-row bb-row-bot';
            row.appendChild(makeAvatar());
            row.appendChild(el);
            log.appendChild(row);
        } else {
            log.appendChild(el);
        }

        scrollDown();
        return el;
    }

    function showTyping() {
        var el = document.createElement('div');
        el.className = 'bb-msg bb-msg-bot bb-typing';
        el.innerHTML = '<span></span><span></span><span></span>';

        var row = document.createElement('div');
        row.className = 'bb-row bb-row-bot';
        row.appendChild(makeAvatar());
        row.appendChild(el);

        log.appendChild(row);
        scrollDown();
        return row;
    }

    // Detects an explicit theme request, e.g. "make it dark mode",
    // "switch to light", "palitan mo ng dark". Normal chat must NOT match.
    function detectThemeCommand(text) {
        var raw = text.toLowerCase().trim();
        var compact = raw.replace(/[^a-z ]/g, '').replace(/\s+/g, ' ').trim();

        // Only an exact bare command such as "dark", "light mode", "ngitngit".
        if (/^(dark|light|night|day|ngitngit|hayag|itom|puti|adlaw|gabii)( mode)?$/.test(compact)) {
            return /^(light|day|hayag|puti|adlaw)/.test(compact) ? 'light' : 'dark';
        }

        var t = ' ' + raw + ' ';
        var dark = /\b(dark|night|black|madilim|dilim|dulom|madulom|ngitngit|itom)\b/.test(t);
        var light = /\b(light|day|bright|white|liwanag|araw|hayag|mahayag|puti|adlaw)\b/.test(t);

        // A real command needs a theme word (mode/theme/...) or an action verb.
        var topic = /\b(mode|theme|tema|itsura|display|appearance|background|bg|kulay|color|colour)\b/.test(t);
        var verb = /\b(make|switch|change|set|turn|use|toggle|gawin|palitan|ilagay|ayusin|gusto|want|pwede|palihog|usba|ilisan)\b/.test(t);
        if (!topic && !verb) return null;

        if (dark && !light) return 'dark';
        if (light && !dark) return 'light';

        // "toggle / switch theme" with no explicit mode.
        if (!dark && !light && /\b(toggle|switch|change|palitan|ilisan|usba)\b/.test(t)) return 'toggle';

        return null;
    }

    // Switches the site theme locally (no AI call needed) and confirms.
    function handleThemeCommand(text) {
        var mode = detectThemeCommand(text);
        if (!mode) return false;

        var applied;
        if (window.BBTheme && typeof window.BBTheme.set === 'function') {
            applied = (mode === 'toggle') ? window.BBTheme.toggle() : window.BBTheme.set(mode);
        } else {
            var rootEl = document.documentElement;
            var current = rootEl.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            applied = (mode === 'toggle') ? (current === 'dark' ? 'light' : 'dark') : mode;
            rootEl.setAttribute('data-theme', applied);
            try { localStorage.setItem('bb-theme', applied); } catch (e) { /* ignore */ }
        }
        applied = (applied === 'dark') ? 'dark' : 'light';

        var reply = 'Done, I switched the website to ' + applied + ' mode. Is there anything else I can help you with?';

        input.value = '';
        autoGrow();
        quick.hidden = true;
        addMessage(text, 'user');
        history.push({ role: 'user', content: text });
        addMessage(reply, 'bot', null, true);
        history.push({ role: 'assistant', content: reply });
        return true;
    }

    // Simple profanity / insult filter (English, Tagalog, Bisaya).
    function hasProfanity(text) {
        var t = ' ' + text.toLowerCase().replace(/[^a-z0-9\s]/g, ' ').replace(/\s+/g, ' ') + ' ';
        var patterns = [
            /\b(fuck|fucking|fucked|fucker|motherfucker|shit|shitty|bitch|bastard|asshole|dickhead|cunt|whore|slut|retard|retarded|moron|idiot|dumbass|stfu|wtf)\b/,
            /\b(shut up|screw you|go to hell|kill yourself|kys)\b/,
            /\bputang?\s*ina\w*/, /\btang\s*ina\w*/, /\bputa\b/, /\bputang\b/,
            /\bgago\w*/, /\bgaga\w*/, /\bgagi\w*/, /\bbobo\w*/, /\btanga\b/,
            /\bulol\w*/, /\bkupal\w*/, /\btarantado\w*/, /\bpunyeta\w*/,
            /\bbwisit\w*/, /\bbuwisit\w*/, /\blintik\w*/, /\bhinayupak\w*/,
            /\bhayop\w*/, /\bhayup\w*/, /\bwalanghiya\w*/, /\bpakyu\b/,
            /\bleche\w*/, /\bkingina\w*/, /\bpeste\w*/, /\bpokpok\w*/, /\bmalandi\w*/,
            /\bbuang\w*/, /\bboang\w*/, /\byawa\w*/, /\bbogo\w*/, /\binutil\w*/, /\bpiste\w*/
        ];
        for (var i = 0; i < patterns.length; i++) {
            if (patterns[i].test(t)) return true;
        }
        return false;
    }

    // Replies calmly to abusive messages without calling the AI.
    // Escalates: 3 offenses within 10 minutes pauses the chat for 3 minutes.
    function handleProfanity(text) {
        if (!hasProfanity(text)) return false;

        var now = Date.now();
        var o = getOffense();

        // Already paused: remind them and keep the input disabled.
        if (o.until && now < o.until) {
            input.value = '';
            autoGrow();
            addMessage(text, 'user');
            addMessage('The chat is paused for a moment due to repeated disrespectful messages. Please try again shortly.', 'bot', null, true);
            setMuted(o.until);
            return true;
        }

        // Reset the counter if the last offense was long ago.
        if (!o.last || now - o.last > OFFENSE_WINDOW) {
            o.count = 0;
        }
        o.count = (o.count || 0) + 1;
        o.last = now;

        input.value = '';
        autoGrow();
        quick.hidden = true;
        addMessage(text, 'user');

        if (o.count >= 3) {
            o.until = now + MUTE_MS;
            saveOffense(o);
            setMuted(o.until);
            addMessage(
                "I've paused the chat for a few minutes because of repeated disrespectful messages. Please come back with a respectful question and I'll be glad to help.",
                'bot',
                null,
                true
            );
        } else {
            saveOffense(o);
            addMessage(
                "Let's keep things calm and respectful, please. I'm here to help with any questions about BugBusters.",
                'bot',
                null,
                true
            );
        }

        return true;
    }

    function setOpen(open) {
        root.classList.toggle('is-open', open);
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Close chat' : 'Open chat');

        if (!open) {
            setExpanded(false); // leaving the chat always returns it to the small size
        }

        if (open) {
            if (!started) {
                started = true;
                addMessage(BBChat.welcome.replace('{greeting}', getGreeting()), 'bot');
                (BBChat.quick || []).forEach(function (q) {
                    var b = document.createElement('button');
                    b.type = 'button';
                    b.textContent = q;
                    b.addEventListener('click', function () { send(q); });
                    quick.appendChild(b);
                });
            }
            setTimeout(function () { input.focus(); autoGrow(); }, 50);
        }
    }

    // Expand the small chat into a centered floating modal, or back.
    function setExpanded(expanded) {
        expanded = !!expanded;

        if (expanded && panel.hidden) {
            setOpen(true);
        }

        root.classList.toggle('is-expanded', expanded);

        if (expandBtn) {
            expandBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            expandBtn.setAttribute('aria-label', expanded ? 'Collapse chat' : 'Expand chat');
            expandBtn.setAttribute('title', expanded ? 'Collapse' : 'Expand');
        }

        if (expanded) {
            setTimeout(function () { input.focus(); }, 320);
        }
    }

    function send(text) {
        text = (text || '').trim();
        if (!text) return;

        if (handleProfanity(text)) return;
        if (handleThemeCommand(text)) return;
        if (busy) return;

        busy = true;
        quick.hidden = true;
        addMessage(text, 'user');
        history.push({ role: 'user', content: text });
        input.value = '';
        autoGrow();

        var typing = showTyping();

        fetch(BBChat.url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ messages: history })
        })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                typing.remove();
                var reply = (data && data.reply) ? data.reply : "I'm sorry, something went wrong on my side. Please try again in a moment.";
                addMessage(reply, 'bot', data && data.links, true);
                history.push({ role: 'assistant', content: reply });
            })
            .catch(function () {
                typing.remove();
                addMessage("I'm having a little trouble connecting right now. Please try again in a moment, and I'll be glad to help.", 'bot', null, true);
                history.pop(); // drop the failed question so the history stays valid
            })
            .then(function () {
                busy = false;
            });
    }

    toggle.addEventListener('click', function () {
        setOpen(panel.hidden);
    });

    if (expandBtn) {
        expandBtn.addEventListener('click', function () {
            setExpanded(!root.classList.contains('is-expanded'));
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function () {
            setExpanded(false);
        });
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        send(input.value);
    });

    // Desktop: Enter sends, Shift + Enter adds a new line.
    // Mobile: Enter always adds a new line; use the send button to send.
    input.addEventListener('input', autoGrow);
    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey && !isMobileInput()) {
            e.preventDefault();
            send(input.value);
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape' || panel.hidden) return;

        if (root.classList.contains('is-expanded')) {
            setExpanded(false);
            if (expandBtn) expandBtn.focus();
        } else {
            setOpen(false);
            toggle.focus();
        }
    });

    // Keep the chat paused across reloads until the mute expires.
    (function restoreMute() {
        var o = getOffense();
        if (o.until && o.until > Date.now()) {
            setMuted(o.until);
        }
    })();
})();