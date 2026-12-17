(function () {
  if (window.uaixAuthorityNavigationReady) {
    return;
  }

  window.uaixAuthorityNavigationReady = true;

  function onReady(callback) {
    if (document.readyState === "loading") {
      document.addEventListener("DOMContentLoaded", callback, { once: true });
      return;
    }

    callback();
  }

  function fallbackCopyText(text) {
    var field = document.createElement("textarea");

    field.value = text;
    field.setAttribute("readonly", "readonly");
    field.style.position = "fixed";
    field.style.top = "-9999px";
    field.style.left = "-9999px";

    document.body.appendChild(field);
    field.select();
    field.setSelectionRange(0, field.value.length);

    try {
      document.execCommand("copy");
    } finally {
      document.body.removeChild(field);
    }
  }

  function copyText(text) {
    if (navigator.clipboard && window.isSecureContext) {
      return navigator.clipboard.writeText(text);
    }

    return new Promise(function (resolve, reject) {
      try {
        fallbackCopyText(text);
        resolve();
      } catch (error) {
        reject(error);
      }
    });
  }

  function getCopyTargetText(targetId) {
    var target = document.getElementById(targetId);

    if (!target) {
      return "";
    }

    if (target.tagName === "INPUT" || target.tagName === "TEXTAREA") {
      return target.value || "";
    }

    return target.textContent || target.innerText || "";
  }

  function flashButtonLabel(button, nextLabel) {
    var originalLabel = button.dataset.originalLabel || button.textContent;
    var resetTimer = Number(button.dataset.resetTimer || 0);

    button.dataset.originalLabel = originalLabel;

    if (resetTimer) {
      window.clearTimeout(resetTimer);
    }

    button.textContent = nextLabel;
    button.dataset.resetTimer = String(
      window.setTimeout(function () {
        button.textContent = originalLabel;
        button.removeAttribute("data-copy-state");
        delete button.dataset.resetTimer;
      }, 1600)
    );
  }

  function initCopyButtons() {
    document.addEventListener("click", function (event) {
      var button = event.target.closest(".uaix-copy-button[data-copy-target]");
      var copiedLabel = "";
      var text = "";

      if (!button) {
        return;
      }

      copiedLabel = button.getAttribute("data-copied-label") || "Copied";
      text = getCopyTargetText(button.getAttribute("data-copy-target"));

      if (!text) {
        flashButtonLabel(button, "Unavailable");
        return;
      }

      copyText(text)
        .then(function () {
          button.setAttribute("data-copy-state", "copied");
          flashButtonLabel(button, copiedLabel);
        })
        .catch(function () {
          flashButtonLabel(button, "Copy failed");
        });
    });
  }

  function initSearchForms() {
    document.addEventListener("submit", function (event) {
      var form = event.target;
      var field = null;
      var query = "";
      var base = "";
      var surface = "";
      var target = "";

      if (
        !form ||
        !form.classList ||
        !form.classList.contains("search-form") ||
        !form.getAttribute("data-search-base")
      ) {
        return;
      }

      field = form.querySelector("[name=s]");

      if (!field) {
        return;
      }

      query = String(field.value || "").trim();

      if (!query) {
        event.preventDefault();
        field.focus();
        return;
      }

      event.preventDefault();

      base = form.getAttribute("data-search-base") || "/";
      base = base.replace(/\/?$/, "/");
      surface = form.getAttribute("data-search-surface") || "";
      target = base + encodeURIComponent(query).replace(/%20/g, "+") + "/";

      if (surface) {
        target += "?surface=" + encodeURIComponent(surface);
      }

      window.location.assign(target);
    });
  }

  function initPrimaryMenu() {
    var nav = document.getElementById("site-navigation");
    var toggle = document.querySelector(".menu-toggle");
    var mobileMedia = window.matchMedia("(max-width: 920px)");
    var openLabel =
      window.uaixNavigationLabels && window.uaixNavigationLabels.open
        ? window.uaixNavigationLabels.open
        : "Menu";
    var closeLabel =
      window.uaixNavigationLabels && window.uaixNavigationLabels.close
        ? window.uaixNavigationLabels.close
        : "Close Menu";

    if (!nav || !toggle) {
      return;
    }

    function setOpen(isOpen) {
      nav.classList.toggle("is-open", isOpen);
      toggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
      toggle.textContent = isOpen ? closeLabel : openLabel;
      document.body.classList.toggle("has-open-menu", isOpen);
    }

    function closeMenu() {
      setOpen(false);
    }

    function findDirectChildWithClass(item, className) {
      var index = 0;

      for (index = 0; index < item.children.length; index += 1) {
        if (item.children[index].classList.contains(className)) {
          return item.children[index];
        }
      }

      return null;
    }

    function findDirectLink(item) {
      var index = 0;

      for (index = 0; index < item.children.length; index += 1) {
        if (item.children[index].tagName === "A") {
          return item.children[index];
        }
      }

      return null;
    }

    function setSubmenuOpen(item, isOpen) {
      var trigger = findDirectLink(item);

      item.classList.toggle("is-submenu-open", isOpen);

      if (trigger) {
        trigger.setAttribute("aria-expanded", isOpen ? "true" : "false");
      }
    }

    function closeDesktopSubmenus(exceptItem) {
      nav.querySelectorAll(".menu-item-has-children.is-submenu-open").forEach(function (item) {
        if (item !== exceptItem) {
          setSubmenuOpen(item, false);
        }
      });
    }

    function initDesktopSubmenus() {
      nav.querySelectorAll(".menu-item-has-children").forEach(function (item) {
        var submenu = findDirectChildWithClass(item, "sub-menu");
        var trigger = findDirectLink(item);
        var closeTimer = 0;

        if (!submenu || !trigger) {
          return;
        }

        trigger.setAttribute("aria-haspopup", "true");
        trigger.setAttribute("aria-expanded", "false");

        function clearCloseTimer() {
          if (closeTimer) {
            window.clearTimeout(closeTimer);
            closeTimer = 0;
          }
        }

        function openSubmenu() {
          if (mobileMedia.matches) {
            return;
          }

          clearCloseTimer();
          closeDesktopSubmenus(item);
          setSubmenuOpen(item, true);
        }

        function shouldStayOpen() {
          try {
            if (item.matches(":hover")) {
              return true;
            }
          } catch (error) {
            // Older engines can ignore the hover check and rely on focus state.
          }

          return item.contains(document.activeElement);
        }

        function scheduleClose() {
          clearCloseTimer();

          closeTimer = window.setTimeout(function () {
            closeTimer = 0;

            if (!shouldStayOpen()) {
              setSubmenuOpen(item, false);
            }
          }, 260);
        }

        item.addEventListener("pointerenter", openSubmenu);
        item.addEventListener("pointerleave", scheduleClose);
        item.addEventListener("focusin", openSubmenu);
        item.addEventListener("focusout", function () {
          window.setTimeout(function () {
            if (!item.contains(document.activeElement)) {
              scheduleClose();
            }
          }, 0);
        });
      });
    }

    initDesktopSubmenus();

    toggle.addEventListener("click", function () {
      setOpen(toggle.getAttribute("aria-expanded") !== "true");
    });

    nav.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function () {
        if (mobileMedia.matches) {
          closeMenu();
        }
      });
    });

    document.addEventListener("click", function (event) {
      if (
        mobileMedia.matches &&
        toggle.getAttribute("aria-expanded") === "true" &&
        !nav.contains(event.target) &&
        !toggle.contains(event.target)
      ) {
        closeMenu();
      } else if (!mobileMedia.matches && !nav.contains(event.target)) {
        closeDesktopSubmenus();
      }
    });

    document.addEventListener("keydown", function (event) {
      var openSubmenu = null;
      var trigger = null;

      if (event.key === "Escape") {
        openSubmenu = nav.querySelector(".menu-item-has-children.is-submenu-open");

        if (!mobileMedia.matches && openSubmenu) {
          trigger = findDirectLink(openSubmenu);
          closeDesktopSubmenus();

          if (trigger) {
            trigger.focus();
          }
        } else if (toggle.getAttribute("aria-expanded") === "true") {
          closeMenu();
          toggle.focus();
        }
      }
    });

    function handleViewportChange(event) {
      if (event.matches) {
        closeDesktopSubmenus();
      } else {
        closeMenu();
      }
    }

    if (typeof mobileMedia.addEventListener === "function") {
      mobileMedia.addEventListener("change", handleViewportChange);
    } else if (typeof mobileMedia.addListener === "function") {
      mobileMedia.addListener(handleViewportChange);
    }
  }

  function initPinnedBrandRow() {
    var body = document.body;
    var utilityRow = document.querySelector(".site-header__utility");
    var mainRow = document.querySelector(".site-header__main");
    var sentinel = document.querySelector(".site-header__main-sentinel");
    var ticking = false;
    var observer = null;

    if (!body || !utilityRow || !mainRow || !sentinel) {
      return;
    }

    function getAdminOffset() {
      var offset = parseFloat(
        window.getComputedStyle(body).getPropertyValue("--uaix-admin-offset")
      );

      return isNaN(offset) ? 0 : offset;
    }

    function updatePinnedState() {
      var adminOffset = getAdminOffset();
      var height = Math.ceil(mainRow.getBoundingClientRect().height);
      var shouldPin =
        window.scrollY > 0 && utilityRow.getBoundingClientRect().bottom <= adminOffset;

      ticking = false;
      body.style.setProperty("--uaix-main-row-height", String(height) + "px");
      body.classList.toggle("has-pinned-brand-row", shouldPin);
      mainRow.classList.toggle("is-pinned", shouldPin);
      sentinel.style.height = shouldPin ? String(height) + "px" : "0px";
    }

    function requestUpdate() {
      if (ticking) {
        return;
      }

      ticking = true;
      window.requestAnimationFrame(updatePinnedState);
    }

    requestUpdate();

    window.addEventListener("scroll", requestUpdate, { passive: true });
    window.addEventListener("resize", requestUpdate);

    if (typeof window.ResizeObserver === "function") {
      observer = new window.ResizeObserver(requestUpdate);
      observer.observe(utilityRow);
      observer.observe(mainRow);
    }
  }

  onReady(function () {
    initCopyButtons();
    initSearchForms();
    initPrimaryMenu();
    initPinnedBrandRow();
  });
})();
