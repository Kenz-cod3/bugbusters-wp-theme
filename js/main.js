(function () {
  "use strict";

  /* ---------- Loading screen ---------- */
  var MIN_SHOW = 1600; // show the loader at least this long (ms) so the logo animation plays
  var MAX_WAIT = 6000; // never block the page longer than this (ms)
  var startTime = Date.now();
  var loaderDone = false;

  function hideLoader() {
    if (loaderDone) return;
    loaderDone = true;
    flyLogoToNavbar();
  }

  /* Smooth flight: loader logo glides into the navbar logo position */
  function flyLogoToNavbar() {
    var body = document.body;
    var preloader = document.getElementById("preloader");
    var stage = preloader ? preloader.querySelector(".preloader-stage") : null;
    var header =
      document.getElementById("site-header") ||
      document.querySelector(".site-header");
    var prefersReduced =
      window.matchMedia &&
      window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    if (!stage || !header || prefersReduced) {
      body.classList.add("is-loaded");
      return;
    }

    var logos = header.querySelectorAll(".logo-image");
    var targetLogo = null;
    for (var i = 0; i < logos.length; i++) {
      if (logos[i].getBoundingClientRect().width) {
        targetLogo = logos[i];
        break;
      }
    }

    if (!targetLogo) {
      body.classList.add("is-loaded");
      return;
    }

    var from = stage.getBoundingClientRect();
    var to = targetLogo.getBoundingClientRect();

    if (!from.width || !from.height || !to.width || !to.height) {
      body.classList.add("is-loaded");
      return;
    }

    var fly = document.createElement("img");
    fly.className = "preloader-fly";
    fly.setAttribute("aria-hidden", "true");
    fly.setAttribute("alt", "");
    fly.src =
      targetLogo.currentSrc || targetLogo.src || targetLogo.getAttribute("src");
    fly.style.left = to.left + "px";
    fly.style.top = to.top + "px";
    fly.style.width = to.width + "px";
    fly.style.height = to.height + "px";

    var scale = from.width / to.width;
    var dx = from.left - to.left;
    var dy = from.top - to.top;
    var landed = false;

    function land() {
      if (landed) return;
      landed = true;
      body.classList.remove("logo-flying");
      if (fly.parentNode) fly.parentNode.removeChild(fly);
    }

    body.classList.add("logo-flying");
    body.appendChild(fly);
    body.classList.add("is-loaded");

    if (typeof fly.animate === "function") {
      var flight = fly.animate(
        [
          {
            transform:
              "translate(" + dx + "px, " + dy + "px) scale(" + scale + ")",
          },
          { transform: "translate(0px, 0px) scale(1)" },
        ],
        {
          duration: 760,
          easing: "cubic-bezier(0.22, 1, 0.36, 1)",
          fill: "forwards",
        },
      );
      flight.onfinish = land;
      flight.oncancel = land;
      setTimeout(land, 1200); // safety net
    } else {
      setTimeout(land, 0);
    }
  }

  function finishLoading() {
    var wait = Math.max(0, MIN_SHOW - (Date.now() - startTime));
    setTimeout(hideLoader, wait);
  }

  if (document.readyState === "complete") {
    finishLoading();
  } else {
    window.addEventListener("load", finishLoading);
  }
  setTimeout(hideLoader, MAX_WAIT); // safety net

  /* ---------- Dark mode ---------- */
  var root = document.documentElement;
  var themeBtn = document.getElementById("theme-toggle");
  var STORAGE_KEY = "bb-theme";

  function getSaved() {
    try {
      return localStorage.getItem(STORAGE_KEY);
    } catch (e) {
      return null;
    }
  }

  function save(theme) {
    try {
      localStorage.setItem(STORAGE_KEY, theme);
    } catch (e) {
      /* ignore */
    }
  }

  function applyTheme(theme) {
    root.setAttribute("data-theme", theme);
    if (themeBtn) {
      var dark = theme === "dark";
      themeBtn.setAttribute("aria-pressed", dark ? "true" : "false");
      themeBtn.setAttribute(
        "aria-label",
        dark ? "Switch to light mode" : "Switch to dark mode",
      );
    }
  }

  // Sync the button with the theme chosen by the early script in <head>
  applyTheme(root.getAttribute("data-theme") === "dark" ? "dark" : "light");

  var reduceMotion =
    window.matchMedia &&
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  function switchTheme(next, x, y) {
    // Fallback: no View Transitions support (or reduced motion) -> CSS color fade only
    if (!document.startViewTransition || reduceMotion) {
      applyTheme(next);
      return;
    }

    root.classList.add("theme-vt");

    var transition = document.startViewTransition(function () {
      applyTheme(next);
    });

    transition.ready.then(function () {
      var radius = Math.hypot(
        Math.max(x, window.innerWidth - x),
        Math.max(y, window.innerHeight - y),
      );
      root.animate(
        {
          clipPath: [
            "circle(0px at " + x + "px " + y + "px)",
            "circle(" + radius + "px at " + x + "px " + y + "px)",
          ],
        },
        {
          duration: 650,
          easing: "cubic-bezier(0.4, 0, 0.2, 1)",
          pseudoElement: "::view-transition-new(root)",
        },
      );
    });

    transition.finished.then(
      function () {
        root.classList.remove("theme-vt");
      },
      function () {
        root.classList.remove("theme-vt");
      },
    );
  }

  if (themeBtn) {
    themeBtn.addEventListener("click", function () {
      var next = root.getAttribute("data-theme") === "dark" ? "light" : "dark";
      var rect = themeBtn.getBoundingClientRect();

      // Icon spin
      themeBtn.classList.remove("is-animating");
      void themeBtn.offsetWidth; // restart the animation
      themeBtn.classList.add("is-animating");
      setTimeout(function () {
        themeBtn.classList.remove("is-animating");
      }, 700);

      switchTheme(next, rect.left + rect.width / 2, rect.top + rect.height / 2);
      save(next);
    });
  }

  // Public API so the chatbot can switch the theme when the visitor asks,
  // for example "make it dark mode".
  window.BBTheme = {
    get: function () {
      return root.getAttribute("data-theme") === "dark" ? "dark" : "light";
    },
    set: function (theme) {
      theme = theme === "dark" ? "dark" : "light";
      if (this.get() === theme) return theme;

      var rect = themeBtn ? themeBtn.getBoundingClientRect() : null;
      var x = rect ? rect.left + rect.width / 2 : window.innerWidth - 60;
      var y = rect ? rect.top + rect.height / 2 : 60;

      switchTheme(theme, x, y);
      save(theme);
      return theme;
    },
    toggle: function () {
      return this.set(this.get() === "dark" ? "light" : "dark");
    },
  };

  // Follow the system setting until the visitor picks one manually
  if (window.matchMedia) {
    var mq = window.matchMedia("(prefers-color-scheme: dark)");
    var onSystemChange = function (e) {
      if (!getSaved()) applyTheme(e.matches ? "dark" : "light");
    };
    if (mq.addEventListener) {
      mq.addEventListener("change", onSystemChange);
    } else if (mq.addListener) {
      mq.addListener(onSystemChange);
    }
  }

  /* ---------- Tech marquee: auto-scroll + drag / swipe ---------- */
  (function initMarquee() {
    var marquee = document.querySelector(".marquee");
    var track = marquee ? marquee.querySelector(".marquee-track") : null;
    var firstGroup = track ? track.querySelector(".marquee-group") : null;
    if (!marquee || !track || !firstGroup) return;

    // Reduced motion: leave the native horizontally scrollable strip (CSS handles it)
    if (reduceMotion) return;

    marquee.classList.add("is-js");

    var AUTO_SPEED = 40; // px per second (auto-scroll to the left)
    var FRICTION = 0.94; // momentum fade after you release (closer to 1 = glides longer)

    var x = 0; // current translateX of the track
    var loopWidth = 0; // width of ONE group (the track holds two copies)
    var velocity = 0; // px per second, from dragging
    var dragging = false;
    var hovering = false;
    var visible = true;
    var pointerId = null;
    var lastX = 0;
    var lastTime = 0;
    var lastFrame = 0;

    function measure() {
      loopWidth = firstGroup.getBoundingClientRect().width;
    }

    function wrap() {
      if (!loopWidth) return;
      while (x <= -loopWidth) x += loopWidth;
      while (x > 0) x -= loopWidth;
    }

    function render() {
      track.style.transform = "translate3d(" + x + "px, 0, 0)";
    }

    function frame(now) {
      var dt = Math.min((now - lastFrame) / 1000, 0.05); // clamp big jumps (tab switch)
      lastFrame = now;

      if (visible && !dragging) {
        // Momentum from the last swipe
        if (Math.abs(velocity) > 5) {
          x += velocity * dt;
          velocity *= Math.pow(FRICTION, dt * 60);
        } else {
          velocity = 0;
          // Keep auto-scrolling (pauses while hovering with a mouse)
          if (!hovering) x -= AUTO_SPEED * dt;
        }
        wrap();
        render();
      }

      window.requestAnimationFrame(frame);
    }

    /* --- Pointer events (mouse, touch and pen) --- */
    marquee.addEventListener("pointerdown", function (e) {
      if (e.pointerType === "mouse" && e.button !== 0) return;
      dragging = true;
      pointerId = e.pointerId;
      lastX = e.clientX;
      lastTime = performance.now();
      velocity = 0;
      marquee.classList.add("is-dragging");
      try {
        marquee.setPointerCapture(pointerId);
      } catch (err) {
        /* ignore */
      }
    });

    marquee.addEventListener("pointermove", function (e) {
      if (!dragging || e.pointerId !== pointerId) return;

      var now = performance.now();
      var dx = e.clientX - lastX;
      var dt = (now - lastTime) / 1000;

      x += dx;
      wrap();
      render();

      if (dt > 0) {
        // Smooth the speed so a flick feels natural
        velocity = velocity * 0.6 + (dx / dt) * 0.4;
      }

      lastX = e.clientX;
      lastTime = now;
    });

    function endDrag(e) {
      if (!dragging || (e && e.pointerId !== pointerId)) return;
      dragging = false;
      marquee.classList.remove("is-dragging");
      try {
        marquee.releasePointerCapture(pointerId);
      } catch (err) {
        /* ignore */
      }
      pointerId = null;

      // If the finger stopped before lifting, don't fling
      if (performance.now() - lastTime > 80) velocity = 0;

      // Limit crazy-fast flicks
      velocity = Math.max(-2500, Math.min(2500, velocity));
    }

    marquee.addEventListener("pointerup", endDrag);
    marquee.addEventListener("pointercancel", endDrag);
    marquee.addEventListener("lostpointercapture", endDrag);

    // Pause auto-scroll on hover (mouse only)
    marquee.addEventListener("pointerenter", function (e) {
      if (e.pointerType === "mouse") hovering = true;
    });
    marquee.addEventListener("pointerleave", function (e) {
      if (e.pointerType === "mouse") hovering = false;
    });

    // Stop images from being dragged like files
    marquee.addEventListener("dragstart", function (e) {
      e.preventDefault();
    });

    // Save work when the strip is off screen
    if ("IntersectionObserver" in window) {
      new IntersectionObserver(function (entries) {
        visible = entries[0].isIntersecting;
      }).observe(marquee);
    }

    // Re-measure when the layout changes
    window.addEventListener("resize", function () {
      measure();
      wrap();
      render();
    });
    window.addEventListener("load", function () {
      measure();
      wrap();
      render();
    });

    measure();
    render();
    lastFrame = performance.now();
    window.requestAnimationFrame(frame);
  })();

  /* ---------- Custom scroll indicator: slim bar + up / down arrows ---------- */
  (function initScrollbar() {
    // Only on devices with a mouse; phones keep their own overlay scrollbar
    if (!window.matchMedia || !window.matchMedia("(pointer: fine)").matches)
      return;

    var STEP = 60; // px moved per arrow click / repeat tick
    var HOLD_DELAY = 350; // ms before holding an arrow starts repeating
    var HOLD_TICK = 16; // ms between repeat ticks

    var ARROW_UP =
      '<svg viewBox="0 0 10 10" aria-hidden="true"><path d="M5 2.5 9 7.5H1z" fill="currentColor"/></svg>';
    var ARROW_DOWN =
      '<svg viewBox="0 0 10 10" aria-hidden="true"><path d="M5 7.5 9 2.5H1z" fill="currentColor"/></svg>';

    // Build: [ up arrow ] [ rail + thumb ] [ down arrow ]
    var track = document.createElement("div");
    track.className = "scroll-track";
    track.setAttribute("aria-hidden", "true");

    var upBtn = document.createElement("button");
    upBtn.type = "button";
    upBtn.className = "scroll-arrow scroll-arrow-up";
    upBtn.tabIndex = -1;
    upBtn.innerHTML = ARROW_UP;

    var rail = document.createElement("div");
    rail.className = "scroll-rail";

    var thumb = document.createElement("div");
    thumb.className = "scroll-thumb";
    rail.appendChild(thumb);

    var downBtn = document.createElement("button");
    downBtn.type = "button";
    downBtn.className = "scroll-arrow scroll-arrow-down";
    downBtn.tabIndex = -1;
    downBtn.innerHTML = ARROW_DOWN;

    track.appendChild(upBtn);
    track.appendChild(rail);
    track.appendChild(downBtn);
    document.body.appendChild(track);
    root.classList.add("has-scrollbar");

    var dragging = false;
    var grabOffset = 0;

    function metrics() {
      var doc = document.documentElement;
      var total = doc.scrollHeight;
      var view = window.innerHeight;
      var railH = rail.clientHeight;
      var thumbH = Math.max(30, railH * (view / total));
      return {
        total: total,
        view: view,
        railH: railH,
        thumbH: thumbH,
        maxScroll: total - view,
      };
    }

    function update() {
      var m = metrics();
      if (m.maxScroll <= 0) {
        track.style.visibility = "hidden";
        return;
      }
      track.style.visibility = "visible";
      var y = window.pageYOffset || document.documentElement.scrollTop || 0;
      var ratio = Math.min(Math.max(y / m.maxScroll, 0), 1);
      thumb.style.height = m.thumbH + "px";
      thumb.style.transform =
        "translateY(" + ratio * (m.railH - m.thumbH) + "px)";

      // Dim an arrow when you can't go any further that way
      upBtn.classList.toggle("is-disabled", y <= 0);
      downBtn.classList.toggle("is-disabled", y >= m.maxScroll - 1);
    }

    function scrollToPointer(clientY) {
      var m = metrics();
      var rect = rail.getBoundingClientRect();
      var pos = clientY - rect.top - grabOffset;
      var space = m.railH - m.thumbH;
      var ratio = space > 0 ? Math.min(Math.max(pos / space, 0), 1) : 0;
      window.scrollTo(0, ratio * m.maxScroll);
    }

    /* --- Thumb drag --- */
    thumb.addEventListener("pointerdown", function (e) {
      dragging = true;
      grabOffset = e.clientY - thumb.getBoundingClientRect().top;
      track.classList.add("is-dragging");
      document.documentElement.style.scrollBehavior = "auto";
      try {
        thumb.setPointerCapture(e.pointerId);
      } catch (err) {
        /* ignore */
      }
      e.preventDefault();
      e.stopPropagation();
    });

    thumb.addEventListener("pointermove", function (e) {
      if (dragging) scrollToPointer(e.clientY);
    });

    function endDrag() {
      if (!dragging) return;
      dragging = false;
      track.classList.remove("is-dragging");
      document.documentElement.style.scrollBehavior = "";
    }

    thumb.addEventListener("pointerup", endDrag);
    thumb.addEventListener("pointercancel", endDrag);

    /* --- Click on the empty rail: jump there --- */
    rail.addEventListener("pointerdown", function (e) {
      if (e.target !== rail) return;
      grabOffset = thumb.offsetHeight / 2;
      scrollToPointer(e.clientY);
    });

    /* --- Arrow buttons: click = one step, hold = keep scrolling --- */
    function bindArrow(btn, direction) {
      var delayTimer = null;
      var repeatTimer = null;

      function step() {
        window.scrollBy({
          top: direction * STEP,
          left: 0,
          behavior: "instant",
        });
      }

      function stop() {
        clearTimeout(delayTimer);
        clearInterval(repeatTimer);
        delayTimer = null;
        repeatTimer = null;
      }

      btn.addEventListener("pointerdown", function (e) {
        if (e.pointerType === "mouse" && e.button !== 0) return;
        e.preventDefault();
        step();
        stop();
        delayTimer = setTimeout(function () {
          repeatTimer = setInterval(step, HOLD_TICK);
        }, HOLD_DELAY);
      });

      btn.addEventListener("pointerup", stop);
      btn.addEventListener("pointerleave", stop);
      btn.addEventListener("pointercancel", stop);
      window.addEventListener("blur", stop);
    }

    bindArrow(upBtn, -1);
    bindArrow(downBtn, 1);

    window.addEventListener("scroll", update, { passive: true });
    window.addEventListener("resize", update);
    window.addEventListener("load", update);
    if ("ResizeObserver" in window)
      new ResizeObserver(update).observe(document.body);
    update();
  })();

  /* ---------- Contact form: show the email of the chosen "Send to" ---------- */
  (function initSendTo() {
    var select = document.getElementById("bb_to");
    var out = document.getElementById("bb_to_email");
    if (!select || !out) return;

    function show() {
      var opt = select.options[select.selectedIndex];
      out.textContent = opt
        ? opt.getAttribute("data-hint") || opt.getAttribute("data-email") || ""
        : "";
    }

    select.addEventListener("change", show);
    show();
  })();

  /* ---------- Contact form: styled "Send to" dropdown ---------- */
  (function initSelectUI() {
    var select = document.getElementById("bb_to");
    if (!select) return;

    var CHEVRON =
      '<svg class="cp-chevron" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>';
    var CHECK =
      '<svg class="cp-check" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>';
    var MAIL =
      '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>';

    var wrap = document.createElement("div");
    wrap.className = "cp-select";

    var trigger = document.createElement("button");
    trigger.type = "button";
    trigger.className = "cp-select-trigger";
    trigger.setAttribute("aria-haspopup", "listbox");
    trigger.setAttribute("aria-expanded", "false");

    var list = document.createElement("ul");
    list.className = "cp-select-list";
    list.setAttribute("role", "listbox");
    list.id = "bb_to_list";
    list.hidden = true;
    trigger.setAttribute("aria-controls", list.id);

    function iconFor(opt) {
      var box = document.createElement("span");
      box.className = "cp-opt-icon";
      var img = opt.getAttribute("data-img");
      if (img) {
        var im = document.createElement("img");
        im.src = img;
        im.alt = "";
        im.loading = "lazy";
        box.appendChild(im);
      } else if (opt.getAttribute("data-initials")) {
        box.textContent = opt.getAttribute("data-initials");
      } else {
        box.classList.add("is-mail");
        box.innerHTML = MAIL;
      }
      return box;
    }

    function textFor(opt) {
      var t = document.createElement("span");
      t.className = "cp-opt-text";
      var a = document.createElement("strong");
      a.textContent = opt.textContent;
      var b = document.createElement("small");
      b.textContent = opt.getAttribute("data-subtext") || opt.getAttribute("data-email") || "";
      t.appendChild(a);
      t.appendChild(b);
      return t;
    }

    var items = [];
    Array.prototype.forEach.call(select.options, function (opt, i) {
      var li = document.createElement("li");
      li.className = "cp-select-option";
      li.setAttribute("role", "option");
      li.id = "bb_to_opt_" + i;
      li.appendChild(iconFor(opt));
      li.appendChild(textFor(opt));
      var tick = document.createElement("span");
      tick.className = "cp-opt-tick";
      tick.innerHTML = CHECK;
      li.appendChild(tick);
      li.addEventListener("click", function () {
        choose(i);
        close(true);
      });
      li.addEventListener("mousemove", function () {
        setActive(i);
      });
      list.appendChild(li);
      items.push(li);
    });

    wrap.appendChild(trigger);
    wrap.appendChild(list);
    select.parentNode.insertBefore(wrap, select.nextSibling);
    select.classList.add("cp-select-native");
    select.tabIndex = -1;
    select.setAttribute("aria-hidden", "true");

    var active = select.selectedIndex;

    function renderTrigger() {
      var opt = select.options[select.selectedIndex];
      trigger.innerHTML = "";
      trigger.appendChild(iconFor(opt));
      trigger.appendChild(textFor(opt));
      trigger.insertAdjacentHTML("beforeend", CHEVRON);
      items.forEach(function (li, i) {
        li.setAttribute(
          "aria-selected",
          i === select.selectedIndex ? "true" : "false",
        );
        li.classList.toggle("is-selected", i === select.selectedIndex);
      });
    }

    function setActive(i) {
      active = Math.max(0, Math.min(items.length - 1, i));
      items.forEach(function (li, n) {
        li.classList.toggle("is-active", n === active);
      });
      trigger.setAttribute("aria-activedescendant", items[active].id);
      items[active].scrollIntoView({ block: "nearest" });
    }

    function choose(i) {
      if (select.selectedIndex !== i) {
        select.selectedIndex = i;
        select.dispatchEvent(new Event("change", { bubbles: true }));
      }
      renderTrigger();
    }

    function isOpen() {
      return !list.hidden;
    }

    function open() {
      list.hidden = false;
      wrap.classList.add("is-open");
      trigger.setAttribute("aria-expanded", "true");
      setActive(select.selectedIndex);
    }

    function close(focusTrigger) {
      list.hidden = true;
      wrap.classList.remove("is-open");
      trigger.setAttribute("aria-expanded", "false");
      trigger.removeAttribute("aria-activedescendant");
      if (focusTrigger) trigger.focus();
    }

    trigger.addEventListener("click", function () {
      isOpen() ? close(false) : open();
    });

    trigger.addEventListener("keydown", function (e) {
      var k = e.key;
      if (k === "ArrowDown" || k === "ArrowUp") {
        e.preventDefault();
        if (!isOpen()) {
          open();
          return;
        }
        setActive(active + (k === "ArrowDown" ? 1 : -1));
      } else if (k === "Home" && isOpen()) {
        e.preventDefault();
        setActive(0);
      } else if (k === "End" && isOpen()) {
        e.preventDefault();
        setActive(items.length - 1);
      } else if (k === "Enter" || k === " ") {
        if (isOpen()) {
          e.preventDefault();
          choose(active);
          close(true);
        }
      } else if (k === "Escape" && isOpen()) {
        e.preventDefault();
        close(true);
      } else if (k === "Tab" && isOpen()) {
        close(false);
      }
    });

    document.addEventListener("click", function (e) {
      if (!wrap.contains(e.target)) close(false);
    });

    // Clicking the "Send to" label focuses the new dropdown
    var label = document.querySelector('label[for="bb_to"]');
    if (label)
      label.addEventListener("click", function (e) {
        e.preventDefault();
        trigger.focus();
      });

    renderTrigger();
  })();

  /* ---------- Hero stats: count up when visible ---------- */
  (function initStats() {
    var stats = document.querySelector(".hero-stats");
    var nums = document.querySelectorAll(".stat-num[data-count]");
    if (!stats || !nums.length) return;

    // Reduced motion / no observer: keep the final numbers already in the HTML
    if (reduceMotion || !("IntersectionObserver" in window)) return;

    var DURATION = 1400; // ms per number
    var STAGGER = 150; // ms between each number
    var started = false;
    var inView = false;

    function easeOut(t) {
      return 1 - Math.pow(1 - t, 3);
    }

    function run(el, delay) {
      var target = parseInt(el.getAttribute("data-count"), 10) || 0;

      setTimeout(function () {
        var start = null;

        function tick(now) {
          if (start === null) start = now;
          var p = Math.min((now - start) / DURATION, 1);
          el.textContent = Math.round(target * easeOut(p)).toLocaleString();
          if (p < 1) {
            window.requestAnimationFrame(tick);
          } else {
            el.classList.add("is-done");
          }
        }

        window.requestAnimationFrame(tick);
      }, delay);
    }

    // Hidden + zero until it is time to play
    stats.classList.add("is-anim");
    nums.forEach(function (el) {
      el.textContent = "0";
    });

    // Play once: the row is on screen AND the loading screen is gone
    function maybeStart() {
      if (started || !inView || !document.body.classList.contains("is-loaded"))
        return;
      started = true;
      stats.classList.add("is-in");
      nums.forEach(function (el, i) {
        run(el, 250 + i * STAGGER);
      });
    }

    new IntersectionObserver(
      function (entries) {
        inView = entries[0].isIntersecting;
        maybeStart();
      },
      { threshold: 0.6 },
    ).observe(stats);

    // Wait for the preloader (body gets .is-loaded when it finishes)
    new MutationObserver(maybeStart).observe(document.body, {
      attributes: true,
      attributeFilter: ["class"],
    });
  })();

  /* ---------- Scroll reveal: headings, cards, and blocks ease in ---------- */
  (function initScrollReveal() {
    // Respect reduced motion and older browsers: content stays visible.
    if (reduceMotion || !("IntersectionObserver" in window)) return;

    var VARIANTS = ["up", "zoom", "fade"];

    var GROUPS = [
      // Hero: play after the loading screen, one item after another.
      {
        selector:
          ".hero .hero-label, .hero h1, .hero .hero-lead, .hero .hero-buttons, .hero .hero-avatars, .hero .hero-stats",
        variant: "up",
        step: 85,
        sequential: true,
      },
      { selector: ".hero .hero-visual", variant: "zoom", step: 0 },
      { selector: ".tech-marquee", variant: "fade", step: 0 },
      { selector: ".section-heading", variant: "up", step: 0 },
      { selector: ".about-item", variant: "up", step: 80 },
      { selector: ".about-facts", variant: "up", step: 0 },
      { selector: ".skill-row", variant: "up", step: 70 },
      { selector: ".team-card", variant: "zoom", step: 80 },
      { selector: ".projects-carousel", variant: "up", step: 0 },
      {
        selector: ".contact-content > *",
        variant: "up",
        step: 80,
        sequential: true,
      },
      { selector: ".contact-page .cp-info", variant: "up", step: 0 },
      { selector: ".contact-page .cp-form-wrap", variant: "zoom", step: 0 },
      { selector: ".member-page .mp-back", variant: "fade", step: 0 },
      { selector: ".mp-hero-card", variant: "zoom", step: 0 },
      { selector: ".mp-card", variant: "up", step: 70, sequential: true },
      { selector: ".footer-brand", variant: "up", step: 0 },
      { selector: ".footer-nav", variant: "up", step: 0 },
    ];

    var targets = [];

    function countSameRowBefore(el, selector) {
      var count = 0;
      var siblings = el.parentNode ? el.parentNode.children : [];

      for (var i = 0; i < siblings.length; i++) {
        var sibling = siblings[i];
        if (sibling === el) break;
        if (!sibling.matches || !sibling.matches(selector)) continue;
        if (sibling.offsetTop === el.offsetTop) count++;
      }

      return count;
    }

    GROUPS.forEach(function (group) {
      var elements = document.querySelectorAll(group.selector);
      var seq = 0;

      Array.prototype.forEach.call(elements, function (el) {
        // Never tag the same element twice (e.g. headings inside a page).
        if (el.hasAttribute("data-bb-reveal")) return;

        var index = group.sequential ? seq : 0;
        if (!group.sequential) {
          index = countSameRowBefore(el, group.selector);
        }

        var delay = Math.min(index * group.step, 360);

        el.setAttribute("data-bb-reveal", "");
        el.style.setProperty("--reveal-delay", delay + "ms");
        el.classList.add("reveal", "reveal-" + group.variant);

        if (group.sequential) seq++;
        targets.push(el);
      });
    });

    function cleanup(el) {
      el.classList.remove("reveal", "is-revealed");
      VARIANTS.forEach(function (variant) {
        el.classList.remove("reveal-" + variant);
      });
      el.style.removeProperty("--reveal-delay");
      el.removeAttribute("data-bb-reveal");
    }

    function animate(el) {
      if (el.classList.contains("is-revealed")) return;

      el.classList.add("is-revealed");

      var finished = false;

      function done(event) {
        if (event && event.target !== el) return;
        if (finished) return;
        finished = true;
        el.removeEventListener("animationend", done);
        cleanup(el);
      }

      el.addEventListener("animationend", done);

      // Safety net in case the animation never fires (tab switch, etc.)
      window.setTimeout(done, 1600);
    }

    var loader = document.getElementById("preloader");

    var loaderDone = function () {
      // Pages without a loading screen (contact, profiles) animate right away.
      return !loader || document.body.classList.contains("is-loaded");
    };

    var pending = [];

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;

          var el = entry.target;
          observer.unobserve(el);

          if (!loaderDone()) {
            pending.push(el);
            return;
          }

          animate(el);
        });
      },
      { threshold: 0.15, rootMargin: "0px 0px -8% 0px" },
    );

    targets.forEach(function (el) {
      observer.observe(el);
    });

    function flushPending() {
      if (!loaderDone()) return;
      pending.splice(0).forEach(animate);
    }

    if (window.MutationObserver) {
      new MutationObserver(flushPending).observe(document.body, {
        attributes: true,
        attributeFilter: ["class"],
      });
    }

    window.addEventListener("load", flushPending);
    flushPending();
  })();

  /* ---------- Homepage "Likes" button ---------- */
  (function initLikes() {
    var btn = document.getElementById("bb-like");
    var countEl = document.getElementById("bb-like-count");
    if (
      !btn ||
      !countEl ||
      typeof BBStats === "undefined" ||
      !BBStats.likeUrl ||
      !BBStats.nonce
    )
      return;

    var busy = false;

    function paint(liked, count) {
      btn.classList.toggle("is-liked", !!liked);
      btn.setAttribute("aria-pressed", liked ? "true" : "false");
      btn.setAttribute("data-liked", liked ? "1" : "0");

      if (typeof count === "number") {
        countEl.textContent = count.toLocaleString();
        countEl.classList.remove("is-done");
        void countEl.offsetWidth; // restart the pop animation
        countEl.classList.add("is-done");
      }
    }

    btn.addEventListener("click", function () {
      if (busy) return;
      busy = true;
      btn.classList.add("is-loading");

      fetch(BBStats.likeUrl, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-WP-Nonce": BBStats.nonce,
        },
        body: "{}",
      })
        .then(function (r) {
          return r.json();
        })
        .then(function (data) {
          if (data && typeof data.liked !== "undefined") {
            paint(data.liked, data.count);
          }
        })
        .catch(function () {
          /* keep the current state */
        })
        .then(function () {
          busy = false;
          btn.classList.remove("is-loading");
        });
    });
  })();

  /* ---------- Featured projects: cursor spark boxes ---------- */
  (function initProjectSparks() {
    var cards = document.querySelectorAll(".project-card");
    if (!cards.length) return;

    var reduce =
      window.matchMedia &&
      window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (reduce || !window.Element || !Element.prototype.animate) return;

    var colors = [
      "#0b7a56",
      "#34d399",
      "#22c55e",
      "#f59e0b",
      "#ef4444",
      "#3b82f6",
      "#8b5cf6",
      "#ec4899",
      "#14b8a6",
      "#eab308",
    ];
    var MAX = 14;
    var active = 0;
    var last = 0;
    var previewTimer = null;

    // Keep the effect inside the Featured Projects section, not the whole screen.
    var section = cards[0].closest ? cards[0].closest(".projects") : null;
    if (!section) return;

    var layer = document.createElement("div");
    layer.className = "project-sparks";
    layer.setAttribute("aria-hidden", "true");
    section.appendChild(layer);

    function layerRect() {
      return layer.getBoundingClientRect();
    }

    function pickColor() {
      return colors[Math.floor(Math.random() * colors.length)];
    }

    function spawn(x, y) {
      if (active >= MAX) return;

      var size = 4 + Math.random() * 6;
      var el = document.createElement("span");
      el.className = "project-spark";
      el.style.width = size + "px";
      el.style.height = size + "px";
      el.style.left = x + "px";
      el.style.top = y + "px";
      el.style.background = pickColor();
      layer.appendChild(el);
      active++;

      var dx = (Math.random() - 0.5) * 70;
      var dy = (Math.random() - 0.5) * 70;
      var rot = (Math.random() - 0.5) * 160;

      var anim = el.animate(
        [
          {
            transform: "translate(-50%, -50%) scale(1) rotate(0deg)",
            opacity: 1,
          },
          {
            transform:
              "translate(calc(-50% + " +
              dx +
              "px), calc(-50% + " +
              dy +
              "px)) scale(0.15) rotate(" +
              rot +
              "deg)",
            opacity: 0,
          },
        ],
        {
          duration: 550 + Math.random() * 350,
          easing: "cubic-bezier(0.22, 1, 0.36, 1)",
        },
      );

      anim.onfinish = anim.oncancel = function () {
        if (el.parentNode) el.parentNode.removeChild(el);
        active = Math.max(0, active - 1);
      };
    }

    function burstOutside(card) {
      var lr = layerRect();
      var r = card.getBoundingClientRect();
      var left = r.left - lr.left;
      var top = r.top - lr.top;
      var right = r.right - lr.left;
      var bottom = r.bottom - lr.top;
      var w = r.width;
      var h = r.height;

      for (var i = 0; i < 6; i++) {
        var side = i % 4;
        var px, py;
        if (side === 0) {
          px = left + Math.random() * w;
          py = top - 6 - Math.random() * 14;
        } else if (side === 1) {
          px = left + Math.random() * w;
          py = bottom + 6 + Math.random() * 14;
        } else if (side === 2) {
          px = left - 6 - Math.random() * 14;
          py = top + Math.random() * h;
        } else {
          px = right + 6 + Math.random() * 14;
          py = top + Math.random() * h;
        }
        spawn(px, py);
      }
    }

    // Sparks over the project preview image (the "screen").
    function spawnOnPreview(card, count) {
      var preview = card.querySelector(".project-preview");
      if (!preview) return;

      var lr = layerRect();
      var r = preview.getBoundingClientRect();
      var left = r.left - lr.left;
      var top = r.top - lr.top;

      for (var i = 0; i < count; i++) {
        spawn(left + Math.random() * r.width, top + Math.random() * r.height);
      }
    }

    function startPreviewRain(card) {
      stopPreviewRain();
      previewTimer = setInterval(function () {
        if (!document.body.contains(card)) {
          stopPreviewRain();
          return;
        }
        spawnOnPreview(card, 1);
      }, 240);
    }

    function stopPreviewRain() {
      if (previewTimer) {
        clearInterval(previewTimer);
        previewTimer = null;
      }
    }

    cards.forEach(function (card) {
      card.addEventListener("pointerenter", function (e) {
        if (e.pointerType === "touch") return;
        burstOutside(card);
        spawnOnPreview(card, 5);
        startPreviewRain(card);
      });

      card.addEventListener("pointerleave", function () {
        stopPreviewRain();
      });

      card.addEventListener("pointermove", function (e) {
        if (e.pointerType === "touch") return;
        var now =
          window.performance && performance.now
            ? performance.now()
            : Date.now();
        if (now - last < 70) return;
        last = now;
        var lr = layerRect();
        spawn(e.clientX - lr.left, e.clientY - lr.top);
      });
    });
  })();

  /* ---------- Featured projects: grid cells light up with color near the cursor ---------- */
  (function initProjectGridColor() {
    var section = document.querySelector(".projects");
    if (!section) return;

    var reduce =
      window.matchMedia &&
      window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (reduce) return;

    var canvas = document.createElement("canvas");
    if (!canvas.getContext) return;

    canvas.className = "projects-grid-canvas";
    canvas.setAttribute("aria-hidden", "true");
    section.insertBefore(canvas, section.firstChild);

    var ctx = canvas.getContext("2d");
    // GitHub contribution-graph greens (light and dark themes).
    var LIGHT_COLORS = ["#9be9a8", "#40c463", "#30a14e", "#216e39"];
    var DARK_COLORS = ["#2ea043", "#3fb950", "#56d364", "#7ee787"];
    var colors = LIGHT_COLORS;
    var CELL = 10; // matches the background grid size
    var LIFE = 1100; // ms for a colored cell to fade out
    var MAX_CELLS = 400;
    var cells = [];
    var rafId = null;
    var width = 0;
    var height = 0;
    var lastCol = null;
    var lastRow = null;

    function syncPalette() {
      var dark = document.documentElement.getAttribute("data-theme") === "dark";
      colors = dark ? DARK_COLORS : LIGHT_COLORS;
    }

    function pickColor() {
      return colors[Math.floor(Math.random() * colors.length)];
    }

    syncPalette();
    if (window.MutationObserver) {
      new MutationObserver(syncPalette).observe(document.documentElement, {
        attributes: true,
        attributeFilter: ["data-theme"],
      });
    }

    function resize() {
      var dpr = Math.min(window.devicePixelRatio || 1, 2);
      width = section.clientWidth;
      height = section.clientHeight;
      canvas.width = Math.round(width * dpr);
      canvas.height = Math.round(height * dpr);
      canvas.style.width = width + "px";
      canvas.style.height = height + "px";
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function addCell(x, y) {
      if (cells.length >= MAX_CELLS) cells.shift();
      cells.push({ x: x, y: y, color: pickColor(), born: performance.now() });
      if (!rafId) rafId = requestAnimationFrame(frame);
    }

    function frame(now) {
      ctx.clearRect(0, 0, width, height);

      var alive = [];
      for (var i = 0; i < cells.length; i++) {
        var cell = cells[i];
        var age = now - cell.born;
        if (age >= LIFE) continue;
        alive.push(cell);

        var alpha = Math.pow(1 - age / LIFE, 1.2) * 0.95;
        ctx.globalAlpha = alpha;
        ctx.fillStyle = cell.color;

        var size = CELL - 2;
        var radius = 2;
        ctx.beginPath();
        if (typeof ctx.roundRect === "function") {
          ctx.roundRect(cell.x + 1, cell.y + 1, size, size, radius);
        } else {
          ctx.rect(cell.x + 1, cell.y + 1, size, size);
        }
        ctx.fill();
      }
      ctx.globalAlpha = 1;
      cells = alive;

      rafId = cells.length ? requestAnimationFrame(frame) : null;
    }

    function paintPath(clientX, clientY) {
      var rect = section.getBoundingClientRect();
      var targetCol = Math.floor((clientX - rect.left) / CELL);
      var targetRow = Math.floor((clientY - rect.top) / CELL);

      if (lastCol === null) {
        addCell(targetCol * CELL, targetRow * CELL);
        lastCol = targetCol;
        lastRow = targetRow;
        return;
      }

      var dc = targetCol - lastCol;
      var dr = targetRow - lastRow;
      var steps = Math.max(Math.abs(dc), Math.abs(dr));
      if (steps === 0) return;

      // Interpolate between the previous and current pointer cell so fast
      // movement leaves a continuous trail instead of gaps.
      var maxSteps = 30;
      var stride = Math.max(1, Math.ceil(steps / maxSteps));
      for (var i = stride; i <= steps; i += stride) {
        var c = lastCol + Math.round((dc * i) / steps);
        var r = lastRow + Math.round((dr * i) / steps);
        addCell(c * CELL, r * CELL);
      }

      lastCol = targetCol;
      lastRow = targetRow;
    }

    section.addEventListener("pointermove", function (e) {
      if (e.pointerType === "touch") return;
      if (e.target.closest && e.target.closest(".project-card")) {
        lastCol = null;
        lastRow = null;
        return;
      }
      paintPath(e.clientX, e.clientY);
    });

    section.addEventListener("pointerleave", function () {
      lastCol = null;
      lastRow = null;
    });

    resize();
    if (window.ResizeObserver) {
      new ResizeObserver(resize).observe(section);
    } else {
      window.addEventListener("resize", resize);
    }
  })();

  /* ---------- Member profile: grid cells light up with color near the cursor ---------- */
  (function initProfileGridColor() {
    var sections = document.querySelectorAll(".mp-projects-section");
    if (!sections.length) return;

    var reduce =
      window.matchMedia &&
      window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (reduce) return;

    var LIGHT_COLORS = ["#9be9a8", "#40c463", "#30a14e", "#216e39"];
    var DARK_COLORS = ["#2ea043", "#3fb950", "#56d364", "#7ee787"];
    var CELL = 10;
    var LIFE = 1100;
    var MAX_CELLS = 400;

    Array.prototype.forEach.call(sections, function (section) {
      var canvas = document.createElement("canvas");
      if (!canvas.getContext) return;

      canvas.className = "mp-grid-canvas";
      canvas.setAttribute("aria-hidden", "true");
      section.insertBefore(canvas, section.firstChild);

      var ctx = canvas.getContext("2d");
      var colors = LIGHT_COLORS;
      var cells = [];
      var rafId = null;
      var width = 0;
      var height = 0;
      var lastCol = null;
      var lastRow = null;

      function syncPalette() {
        var dark =
          document.documentElement.getAttribute("data-theme") === "dark";
        colors = dark ? DARK_COLORS : LIGHT_COLORS;
      }

      function pickColor() {
        return colors[Math.floor(Math.random() * colors.length)];
      }

      syncPalette();
      if (window.MutationObserver) {
        new MutationObserver(syncPalette).observe(document.documentElement, {
          attributes: true,
          attributeFilter: ["data-theme"],
        });
      }

      function resize() {
        var dpr = Math.min(window.devicePixelRatio || 1, 2);
        width = section.clientWidth;
        height = section.clientHeight;
        canvas.width = Math.round(width * dpr);
        canvas.height = Math.round(height * dpr);
        canvas.style.width = width + "px";
        canvas.style.height = height + "px";
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      }

      function addCell(x, y) {
        if (cells.length >= MAX_CELLS) cells.shift();
        cells.push({ x: x, y: y, color: pickColor(), born: performance.now() });
        if (!rafId) rafId = requestAnimationFrame(frame);
      }

      function frame(now) {
        ctx.clearRect(0, 0, width, height);

        var alive = [];
        for (var i = 0; i < cells.length; i++) {
          var cell = cells[i];
          var age = now - cell.born;
          if (age >= LIFE) continue;
          alive.push(cell);

          ctx.globalAlpha = Math.pow(1 - age / LIFE, 1.2) * 0.95;
          ctx.fillStyle = cell.color;

          var size = CELL - 2;
          ctx.beginPath();
          if (typeof ctx.roundRect === "function") {
            ctx.roundRect(cell.x + 1, cell.y + 1, size, size, 2);
          } else {
            ctx.rect(cell.x + 1, cell.y + 1, size, size);
          }
          ctx.fill();
        }
        ctx.globalAlpha = 1;
        cells = alive;

        rafId = cells.length ? requestAnimationFrame(frame) : null;
      }

      function paintPath(clientX, clientY) {
        var rect = section.getBoundingClientRect();
        var targetCol = Math.floor((clientX - rect.left) / CELL);
        var targetRow = Math.floor((clientY - rect.top) / CELL);

        if (lastCol === null) {
          addCell(targetCol * CELL, targetRow * CELL);
          lastCol = targetCol;
          lastRow = targetRow;
          return;
        }

        var dc = targetCol - lastCol;
        var dr = targetRow - lastRow;
        var steps = Math.max(Math.abs(dc), Math.abs(dr));
        if (steps === 0) return;

        var stride = Math.max(1, Math.ceil(steps / 30));
        for (var i = stride; i <= steps; i += stride) {
          addCell(
            (lastCol + Math.round((dc * i) / steps)) * CELL,
            (lastRow + Math.round((dr * i) / steps)) * CELL,
          );
        }

        lastCol = targetCol;
        lastRow = targetRow;
      }

      section.addEventListener("pointermove", function (e) {
        if (e.pointerType === "touch") return;
        // Don't paint over the carousel itself, only the grid around it
        if (e.target.closest && e.target.closest(".mp-projects-track")) {
          lastCol = null;
          lastRow = null;
          return;
        }
        paintPath(e.clientX, e.clientY);
      });

      section.addEventListener("pointerleave", function () {
        lastCol = null;
        lastRow = null;
      });

      resize();
      if (window.ResizeObserver) {
        new ResizeObserver(resize).observe(section);
      } else {
        window.addEventListener("resize", resize);
      }
    });
  })();

  /* ---------- Project sliders (featured projects + member profiles) ---------- */
  (function initProjectSliders() {
    var tracks = Array.prototype.slice.call(
      document.querySelectorAll("[data-projects-slider]"),
    );

    tracks.forEach(function (track) {
      var slides = Array.prototype.slice.call(
        track.querySelectorAll("[data-proj-slide]"),
      );
      if (slides.length < 2) return;

      var root =
        (track.closest && track.closest("[data-projects-carousel]")) ||
        document;
      var watch = root === document ? track : root;
      var prevBtn = root.querySelector("[data-proj-prev]");
      var nextBtn = root.querySelector("[data-proj-next]");
      var dots = Array.prototype.slice.call(
        root.querySelectorAll("[data-proj-dot]"),
      );
      var currentEl = root.querySelector("[data-proj-current]");

      var index = 0;
      var ticking = false;
      var autoTimer = null;
      var AUTO_MS = 6500;
      var inView = false;
      var hovered = false;
      var focused = false;

      function paint(i) {
        index = (i + slides.length) % slides.length;

        slides.forEach(function (slide, n) {
          var active = n === index;
          slide.classList.toggle("is-active", active);
          slide.setAttribute("aria-hidden", active ? "false" : "true");
          if ("inert" in slide) slide.inert = !active;
        });

        dots.forEach(function (dot, n) {
          var active = n === index;
          dot.classList.toggle("is-active", active);
          if (active) {
            dot.setAttribute("aria-current", "true");
          } else {
            dot.removeAttribute("aria-current");
          }
        });

        if (currentEl) currentEl.textContent = String(index + 1);
      }

      function go(i, smooth) {
        var next = (i + slides.length) % slides.length;
        var behavior = smooth && !reduceMotion ? "smooth" : "auto";

        paint(next);

        if (typeof track.scrollTo === "function") {
          track.scrollTo({
            left: track.clientWidth * next,
            behavior: behavior,
          });
        } else {
          track.scrollLeft = track.clientWidth * next;
        }
      }

      function onScroll() {
        if (ticking) return;
        ticking = true;

        window.requestAnimationFrame(function () {
          var width = track.clientWidth || 1;
          var visible = Math.round(track.scrollLeft / width);
          if (visible !== index) paint(visible);
          ticking = false;
        });
      }

      function canAutoPlay() {
        return (
          !reduceMotion && inView && !hovered && !focused && !document.hidden
        );
      }

      function syncAutoPlay() {
        if (autoTimer) {
          clearInterval(autoTimer);
          autoTimer = null;
        }

        if (!canAutoPlay()) return;

        autoTimer = setInterval(function () {
          go(index + 1, true);
        }, AUTO_MS);
      }

      function manualGo(next) {
        go(next, true);
        syncAutoPlay();
      }

      track.addEventListener("scroll", onScroll, { passive: true });

      if (prevBtn) {
        prevBtn.addEventListener("click", function () {
          manualGo(index - 1);
        });
      }

      if (nextBtn) {
        nextBtn.addEventListener("click", function () {
          manualGo(index + 1);
        });
      }

      dots.forEach(function (dot) {
        dot.addEventListener("click", function () {
          var next = parseInt(dot.getAttribute("data-proj-dot"), 10);
          if (!isNaN(next)) manualGo(next);
        });
      });

      track.addEventListener("keydown", function (e) {
        if (e.key === "ArrowLeft") {
          e.preventDefault();
          manualGo(index - 1);
        } else if (e.key === "ArrowRight") {
          e.preventDefault();
          manualGo(index + 1);
        } else if (e.key === "Home") {
          e.preventDefault();
          manualGo(0);
        } else if (e.key === "End") {
          e.preventDefault();
          manualGo(slides.length - 1);
        }
      });

      watch.addEventListener("mouseenter", function () {
        hovered = true;
        syncAutoPlay();
      });

      watch.addEventListener("mouseleave", function () {
        hovered = false;
        syncAutoPlay();
      });

      watch.addEventListener("focusin", function () {
        focused = true;
        syncAutoPlay();
      });

      watch.addEventListener("focusout", function (e) {
        if (!watch.contains(e.relatedTarget)) {
          focused = false;
          syncAutoPlay();
        }
      });

      document.addEventListener("visibilitychange", syncAutoPlay);

      if ("IntersectionObserver" in window) {
        new IntersectionObserver(
          function (entries) {
            inView = entries[0].isIntersecting;
            syncAutoPlay();
          },
          { threshold: 0.35 },
        ).observe(track);
      } else {
        inView = true;
        syncAutoPlay();
      }

      paint(0);
    });
  })();

  /* ---------- Navigation ---------- */
  var header = document.getElementById("site-header");
  var toggle = document.querySelector(".nav-toggle");
  var nav = document.getElementById("primary-nav");
  if (!header || !toggle || !nav) return;

  var links = nav.querySelectorAll('a[href^="#"]');

  /* ---------- Mobile menu ---------- */
  function setMenu(open) {
    nav.classList.toggle("is-open", open);
    toggle.setAttribute("aria-expanded", open ? "true" : "false");
    toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
  }

  toggle.addEventListener("click", function () {
    setMenu(toggle.getAttribute("aria-expanded") !== "true");
  });

  links.forEach(function (link) {
    link.addEventListener("click", function () {
      setMenu(false);
    });
  });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") setMenu(false);
  });

  document.addEventListener("click", function (e) {
    if (!header.contains(e.target)) setMenu(false);
  });

  window.addEventListener("resize", function () {
    if (window.innerWidth > 860) setMenu(false);
  });

  /* ---------- Header shadow ---------- */
  function updateHeader() {
    var y = window.pageYOffset || document.documentElement.scrollTop || 0;
    header.classList.toggle("is-scrolled", y > 10);
  }

  /* ---------- Active link follows the section on screen ---------- */
  var items = [];
  links.forEach(function (link) {
    if (link.classList.contains("nav-button")) return;
    var section = document.getElementById(link.getAttribute("href").slice(1));
    if (section) items.push({ link: link, section: section });
  });

  var currentLink = null;

  function setActive() {
    if (!items.length) return;

    var y = window.pageYOffset || document.documentElement.scrollTop || 0;
    var line = y + window.innerHeight * 0.35; // reading line (35% from top of screen)
    var current = items[0]; // Home by default

    items.forEach(function (item) {
      var top = item.section.getBoundingClientRect().top + y;
      if (top <= line) current = item;
    });

    var atBottom =
      window.innerHeight + y >= document.documentElement.scrollHeight - 4;
    if (atBottom) current = items[items.length - 1];

    if (current.link === currentLink) return;
    currentLink = current.link;

    items.forEach(function (item) {
      var on = item.link === currentLink;
      item.link.classList.toggle("is-active", on);
      if (on) {
        item.link.setAttribute("aria-current", "true");
      } else {
        item.link.removeAttribute("aria-current");
      }
    });
  }

  /* ---------- Run on scroll (throttled with requestAnimationFrame) ---------- */
  var ticking = false;

  function onScroll() {
    if (ticking) return;
    ticking = true;
    window.requestAnimationFrame(function () {
      updateHeader();
      setActive();
      ticking = false;
    });
  }

  window.addEventListener("scroll", onScroll, { passive: true });
  window.addEventListener("resize", onScroll);
  window.addEventListener("load", onScroll);
  window.addEventListener("hashchange", onScroll);

  updateHeader();
  setActive();
})();
/* ---------- Project details dialog ---------- */
(function initProjectDetails() {
  var modal = document.getElementById("project-modal");
  if (!modal || typeof modal.showModal !== "function") return;

  var mImg = modal.querySelector("#project-modal-img");
  var mMedia = modal.querySelector(".project-modal-media");
  var mCat = modal.querySelector("#project-modal-category");
  var mTitle = modal.querySelector("#project-modal-title");
  var mSub = modal.querySelector("#project-modal-subtitle");
  var mDesc = modal.querySelector("#project-modal-desc");
  var mFactsHead = modal.querySelector("#project-modal-facts-head");
  var mFacts = modal.querySelector("#project-modal-facts");
  var mFeaturesHead = modal.querySelector("#project-modal-features-head");
  var mFeatures = modal.querySelector("#project-modal-features");
  var mStack = modal.querySelector("#project-modal-stack");
  var mActs = modal.querySelector("#project-modal-actions");

  function fill(card) {
    var img = card.querySelector(".project-preview img");
    var cat = card.querySelector(".project-category");
    var title = card.querySelector(".project-info h3");
    var desc = card.querySelector(".project-info > p");
    var stack = card.querySelector(".project-stack");
    var acts = card.querySelector(".project-actions");

    if (img && img.getAttribute("src")) {
      mImg.src = img.getAttribute("src");
      mImg.alt = img.getAttribute("alt") || "";
      mMedia.hidden = false;
    } else {
      mImg.removeAttribute("src");
      mImg.alt = "";
      mMedia.hidden = true;
    }

    mCat.textContent = cat ? cat.textContent.trim() : "";
    mTitle.textContent = title ? title.textContent.trim() : "";
    var subtitle = (card.getAttribute("data-subtitle") || "").trim();
    if (mSub) {
      mSub.textContent = subtitle;
      mSub.hidden = subtitle === "";
    }

    var fullDesc = (card.getAttribute("data-desc") || "").trim();
    mDesc.textContent =
      fullDesc || (desc ? desc.textContent.trim() : "");

    if (mFacts) {
      mFacts.innerHTML = "";
      [
        { key: "role", label: "Role" },
        { key: "type", label: "Type" },
        { key: "institution", label: "Institution" },
        { key: "platforms", label: "Platforms" },
        { key: "place", label: "Where" },
        { key: "year", label: "Completed" },
      ].forEach(function (fact) {
        var value = (card.getAttribute("data-" + fact.key) || "").trim();
        if (!value) return;
        var row = document.createElement("div");
        row.className = "project-fact";
        var dt = document.createElement("dt");
        dt.textContent = fact.label;
        var dd = document.createElement("dd");
        dd.textContent = value;
        row.appendChild(dt);
        row.appendChild(dd);
        mFacts.appendChild(row);
      });
      mFacts.hidden = mFacts.children.length === 0;
      if (mFactsHead) mFactsHead.hidden = mFacts.hidden;
    }

    if (mFeatures) {
      mFeatures.innerHTML = "";
      (card.getAttribute("data-features") || "")
        .split("|")
        .forEach(function (text) {
          text = text.trim();
          if (!text) return;
          var li = document.createElement("li");
          li.textContent = text;
          mFeatures.appendChild(li);
        });
      mFeatures.hidden = mFeatures.children.length === 0;
      if (mFeaturesHead) mFeaturesHead.hidden = mFeatures.hidden;
    }

    mStack.innerHTML = "";
    var techList = (card.getAttribute("data-tech") || "")
      .split(",")
      .map(function (t) {
        return t.trim();
      })
      .filter(Boolean);

    if (techList.length) {
      techList.forEach(function (name) {
        var item = document.createElement("li");
        item.textContent = name;
        mStack.appendChild(item);
      });
    } else if (stack) {
      Array.prototype.forEach.call(stack.children, function (li) {
        var item = document.createElement("li");
        item.textContent = li.textContent.trim();
        mStack.appendChild(item);
      });
    }

    mActs.innerHTML = "";
    if (acts) {
      Array.prototype.forEach.call(acts.children, function (el) {
        if (el.hasAttribute("data-project-details")) return;
        var link = el.cloneNode(true);
        link.addEventListener("click", function () {
          if (modal.open) modal.close();
        });
        mActs.appendChild(link);
      });
    }
  }

  document.querySelectorAll("[data-project-details]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var card = btn.closest(".project-card");
      if (!card) return;
      fill(card);
      modal.showModal();
    });
  });

  modal.addEventListener("click", function (e) {
    if (e.target === modal) modal.close();
  });

  modal.querySelectorAll("[data-modal-close]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      modal.close();
    });
  });
})();
