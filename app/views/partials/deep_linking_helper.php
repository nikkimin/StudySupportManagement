<?php
/**
 * Universal Deep Linking, Tab Auto-Switch & Smooth Scroll/Highlight Helper
 * Included across admin, teacher, and student layouts.
 */
?>
<style>
/* ─── Pulse Highlight Glow Effect ─── */
@keyframes highlightPulseGlow {
    0% {
        box-shadow: 0 0 0 0 rgba(244, 152, 25, 0.8);
        outline: 3px solid #F49819;
        background-color: rgba(244, 152, 25, 0.16) !important;
    }
    40% {
        box-shadow: 0 0 0 12px rgba(244, 152, 25, 0.2);
        outline: 3px solid rgba(244, 152, 25, 0.6);
        background-color: rgba(244, 152, 25, 0.1) !important;
    }
    70% {
        box-shadow: 0 0 0 16px rgba(244, 152, 25, 0);
        outline: 2px solid rgba(244, 152, 25, 0.3);
        background-color: rgba(244, 152, 25, 0.05) !important;
    }
    100% {
        box-shadow: 0 0 0 0 rgba(244, 152, 25, 0);
        outline: none;
    }
}

.highlight-pulse-active {
    animation: highlightPulseGlow 2.6s cubic-bezier(0.22, 1, 0.36, 1) forwards !important;
    border-radius: 12px;
    z-index: 10;
    position: relative;
}

/* Table row cell pulse effect for clear blinking (nháy) */
tr.highlight-pulse-active td,
.highlight-pulse-active > td {
    animation: highlightPulseRowCells 2.6s cubic-bezier(0.22, 1, 0.36, 1) forwards !important;
}

@keyframes highlightPulseRowCells {
    0% {
        background-color: rgba(245, 158, 11, 0.45) !important;
        box-shadow: inset 0 2px 0 #f59e0b, inset 0 -2px 0 #f59e0b;
    }
    20% {
        background-color: rgba(245, 158, 11, 0.08) !important;
        box-shadow: none;
    }
    40% {
        background-color: rgba(245, 158, 11, 0.45) !important;
        box-shadow: inset 0 2px 0 #f59e0b, inset 0 -2px 0 #f59e0b;
    }
    60% {
        background-color: rgba(245, 158, 11, 0.1) !important;
        box-shadow: none;
    }
    80% {
        background-color: rgba(245, 158, 11, 0.35) !important;
        box-shadow: inset 0 2px 0 #f59e0b, inset 0 -2px 0 #f59e0b;
    }
    100% {
        background-color: inherit;
        box-shadow: none;
    }
}

/* Row & Card Interactive Affordance */
.clickable-interactive {
    cursor: pointer !important;
    transition: transform 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease !important;
}
.clickable-interactive:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08) !important;
}

.clickable-row {
    cursor: pointer !important;
    transition: background-color 0.15s ease, transform 0.15s ease !important;
}
.clickable-row:hover {
    background-color: rgba(22, 83, 142, 0.05) !important;
}
[data-theme="dark"] .clickable-row:hover {
    background-color: rgba(123, 174, 232, 0.12) !important;
}
</style>

<script>
/**
 * Auto-navigates, switches tabs and highlights target elements based on URL hash or query params
 */
(function() {
    function getDeepLinkTargetId() {
        const hash = window.location.hash ? window.location.hash.replace('#', '').trim() : '';
        if (hash) return hash;

        const urlParams = new URLSearchParams(window.location.search);
        const highlight = urlParams.get('highlight') || urlParams.get('target') || urlParams.get('student_id');
        if (highlight) return highlight.trim();

        return null;
    }

    function checkAndSwitchTabForElement(targetEl) {
        if (!targetEl) return;

        // Check if inside a Bootstrap tab pane that is not active
        const tabPane = targetEl.closest('.tab-pane, .tab-pane-grade');
        if (tabPane) {
            const paneId = tabPane.id;
            if (paneId) {
                // Try finding standard bootstrap tab button targeting this pane
                const tabTrigger = document.querySelector(`[data-bs-target="#${paneId}"], [href="#${paneId}"], [data-target="#${paneId}"]`);
                if (tabTrigger) {
                    if (typeof bootstrap !== 'undefined' && bootstrap.Tab) {
                        try {
                            bootstrap.Tab.getOrCreateInstance(tabTrigger).show();
                        } catch (e) {
                            tabTrigger.click();
                        }
                    } else {
                        tabTrigger.click();
                    }
                } else {
                    // Try custom student grade tab pattern (e.g. paneAttendance -> tabAttendance)
                    const customTabId = paneId.replace('pane', 'tab');
                    const customTabBtn = document.getElementById(customTabId);
                    if (customTabBtn && typeof customTabBtn.click === 'function') {
                        customTabBtn.click();
                    }
                }
            }
        }
    }

    function scrollToAndHighlight(targetId) {
        if (!targetId) return;

        const cleanId = String(targetId).replace('#', '').replace('att-student-', '').replace('student-row-', '');
        const targetEl = document.getElementById(targetId)
            || document.getElementById('att-student-' + cleanId)
            || document.getElementById('student-row-' + cleanId)
            || document.querySelector(`[data-highlight-id="${targetId}"]`)
            || document.querySelector(`[data-highlight-id="${cleanId}"]`);
        if (!targetEl) return;

        checkAndSwitchTabForElement(targetEl);

        // Small delay to ensure tab display transition finishes
        setTimeout(() => {
            targetEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            targetEl.classList.remove('highlight-pulse-active');
            void targetEl.offsetWidth; // trigger reflow
            targetEl.classList.add('highlight-pulse-active');

            setTimeout(() => {
                targetEl.classList.remove('highlight-pulse-active');
            }, 2700);
        }, 120);
    }

    window.scrollToAndHighlight = scrollToAndHighlight;

    // Check on page load
    window.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const tabParam = urlParams.get('tab');
        if (tabParam) {
            // e.g. ?tab=attendance
            const tabBtn = document.getElementById('tab' + tabParam.charAt(0).toUpperCase() + tabParam.slice(1)) 
                        || document.querySelector(`[data-bs-target="#tab${tabParam.charAt(0).toUpperCase() + tabParam.slice(1)}"]`)
                        || document.querySelector(`[data-bs-target="#tab${tabParam}"]`)
                        || document.querySelector(`[data-bs-target="#pane${tabParam.charAt(0).toUpperCase() + tabParam.slice(1)}"]`);
            if (tabBtn) {
                if (typeof bootstrap !== 'undefined' && bootstrap.Tab) {
                    try { bootstrap.Tab.getOrCreateInstance(tabBtn).show(); } catch (e) { tabBtn.click(); }
                } else {
                    tabBtn.click();
                }
            }
        }

        const targetId = getDeepLinkTargetId();
        if (targetId) {
            // Allow page components to initialize
            setTimeout(() => {
                scrollToAndHighlight(targetId);
            }, 250);
        }
    });

    // Also support hash changes dynamically without full reload
    window.addEventListener('hashchange', () => {
        const targetId = getDeepLinkTargetId();
        if (targetId) {
            scrollToAndHighlight(targetId);
        }
    });
})();
</script>
