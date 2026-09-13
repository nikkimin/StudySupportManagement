<?php
/**
 * Universal Deep Linking, Tab Auto-Switch & Smooth Scroll/Highlight Helper
 * Included across admin, teacher, and student layouts.
 */
?>
<style>
/* ─── Pulse Highlight Glow Effect (Nháy sáng viền cam 3 nhịp) ─── */
@keyframes alertPulseGlow {
    0% {
        box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.85);
        outline: 3px solid #f59e0b;
        background-color: rgba(245, 158, 11, 0.28) !important;
    }
    18% {
        box-shadow: 0 0 0 10px rgba(245, 158, 11, 0.15);
        outline: 3px solid rgba(245, 158, 11, 0.5);
        background-color: rgba(245, 158, 11, 0.08) !important;
    }
    36% {
        box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.85);
        outline: 3px solid #f59e0b;
        background-color: rgba(245, 158, 11, 0.28) !important;
    }
    54% {
        box-shadow: 0 0 0 10px rgba(245, 158, 11, 0.15);
        outline: 3px solid rgba(245, 158, 11, 0.5);
        background-color: rgba(245, 158, 11, 0.08) !important;
    }
    72% {
        box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.85);
        outline: 3px solid #f59e0b;
        background-color: rgba(245, 158, 11, 0.22) !important;
    }
    100% {
        box-shadow: 0 0 0 0 rgba(245, 158, 11, 0);
        outline: none;
        background-color: inherit;
    }
}

.highlight-flash-target,
.highlight-pulse-active {
    animation: alertPulseGlow 2.4s cubic-bezier(0.22, 1, 0.36, 1) forwards !important;
    border-radius: 10px;
    z-index: 10;
    position: relative;
}

/* Table row cell pulse effect for clear blinking (nháy) */
tr.highlight-flash-target td,
tr.highlight-pulse-active td,
.highlight-flash-target > td,
.highlight-pulse-active > td {
    animation: highlightPulseRowCells 2.4s cubic-bezier(0.22, 1, 0.36, 1) forwards !important;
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
 * Auto-navigates, switches tabs, expands accordions/split-panes, and highlights target elements based on URL hash or query params
 */
(function() {
    function getDeepLinkTargetInfo() {
        const hash = window.location.hash ? window.location.hash.replace('#', '').trim() : '';
        const urlParams = new URLSearchParams(window.location.search);

        const highlightId = urlParams.get('highlight_id') 
                         || urlParams.get('highlight_session') 
                         || urlParams.get('session_id')
                         || urlParams.get('highlight_student')
                         || urlParams.get('student_id')
                         || urlParams.get('highlight') 
                         || urlParams.get('target');

        const focus = urlParams.get('focus'); // e.g. 'attendance', 'lesson'

        return {
            target: highlightId ? highlightId.trim() : (hash || null),
            isSession: !!(urlParams.get('highlight_session') || urlParams.get('session_id') || (hash && hash.startsWith('session-'))),
            focus: focus ? focus.trim() : null
        };
    }

    function checkAndSwitchTabForElement(targetEl) {
        if (!targetEl) return;

        // Check if inside a Bootstrap tab pane that is not active
        const tabPane = targetEl.closest('.tab-pane, .tab-pane-grade');
        if (tabPane) {
            const paneId = tabPane.id;
            if (paneId) {
                if (paneId === 'paneGrades' && typeof window.switchTab === 'function') {
                    try { window.switchTab('grades'); } catch (e) {}
                } else if (paneId === 'paneAttendance') {
                    if (typeof window.switchTab === 'function') {
                        try { window.switchTab('attendance'); } catch (e) {}
                    }
                    if (typeof window.switchMainView === 'function') {
                        try { window.switchMainView('attendance'); } catch (e) {}
                    }
                } else if (paneId === 'paneRoadmap' && typeof window.switchMainView === 'function') {
                    try { window.switchMainView('roadmap'); } catch (e) {}
                }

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
                }
            }
        }

        // Check if inside a Bootstrap collapse/accordion that is hidden
        const collapseEl = targetEl.closest('.collapse:not(.show)');
        if (collapseEl && typeof bootstrap !== 'undefined' && bootstrap.Collapse) {
            try {
                bootstrap.Collapse.getOrCreateInstance(collapseEl).show();
            } catch (e) {}
        }
    }

    function scrollToAndHighlight(targetId, isSession, focus) {
        if (!targetId) return;

        const cleanId = String(targetId).replace('#', '').replace('session-', '').replace('ticket-', '').replace('enrollment-', '').replace('contract-', '').replace('cr-', '').replace('att-student-', '').replace('student-row-', '');

        // 1. Trường hợp là session trong trang chi tiết lớp (Classes show)
        if (isSession || document.getElementById('session-item-' + cleanId) || document.getElementById('lesson-pane-' + cleanId)) {
            // Mở tab sessions nếu đang ở tab khác
            if (typeof window.showMainTab === 'function') {
                const btnTab = document.getElementById('btn-tab-sessions') || document.getElementById('btn-tab-lessons');
                if (btnTab) window.showMainTab('sessions', btnTab);
            } else if (typeof window.showTab === 'function') {
                const btnTab = document.getElementById('btn-tab-lessons');
                if (btnTab) window.showTab('lessons', btnTab);
            }

            // Chọn session ở cột trái
            if (typeof window.selectSession === 'function') {
                try {
                    window.selectSession(parseInt(cleanId, 10));
                } catch (e) {}
            }

            // Nếu có tham số focus (attendance hoặc lesson)
            if (focus && typeof window.showSubTab === 'function') {
                try {
                    const subBtn = document.querySelector(`.subtab-btn-${cleanId}[data-tab="${focus}"]`);
                    if (subBtn) window.showSubTab(parseInt(cleanId, 10), focus, subBtn);
                } catch (e) {}
            }

            // Nháy sáng cả item ở cột trái và pane ở cột phải
            const sessionItem = document.getElementById('session-item-' + cleanId);
            const lessonPane  = document.getElementById('lesson-pane-' + cleanId);

            [sessionItem, lessonPane].forEach(el => {
                if (el) {
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    el.classList.remove('highlight-flash-target', 'highlight-pulse-active');
                    void el.offsetWidth;
                    el.classList.add('highlight-flash-target');
                    setTimeout(() => el.classList.remove('highlight-flash-target'), 2600);
                }
            });
            return;
        }

        // 2. Tìm phần tử mục tiêu phổ quát
        const targetEl = document.getElementById(targetId)
            || document.getElementById('ticket-' + cleanId)
            || document.getElementById('enrollment-' + cleanId)
            || document.getElementById('contract-' + cleanId)
            || document.getElementById('cr-' + cleanId)
            || document.getElementById('review_note_box')
            || document.getElementById('att-student-' + cleanId)
            || document.getElementById('student-row-' + cleanId)
            || document.getElementById('grade-row-' + cleanId)
            || document.getElementById('grade-row-sub_' + cleanId)
            || document.getElementById('day-' + cleanId)
            || document.getElementById('cal-' + cleanId)
            || document.querySelector(`[data-req-id="${cleanId}"]`)
            || document.querySelector(`[data-highlight-id="${targetId}"]`)
            || document.querySelector(`[data-highlight-id="${cleanId}"]`)
            || (targetId === 'today' ? (document.getElementById('today') || document.querySelector('.today-cell')) : null);

        if (!targetEl) return;

        checkAndSwitchTabForElement(targetEl);

        setTimeout(() => {
            targetEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            targetEl.classList.remove('highlight-flash-target', 'highlight-pulse-active');
            void targetEl.offsetWidth; // trigger reflow
            targetEl.classList.add('highlight-flash-target');

            setTimeout(() => {
                targetEl.classList.remove('highlight-flash-target', 'highlight-pulse-active');
            }, 2600);
        }, 150);
    }

    window.scrollToAndHighlight = scrollToAndHighlight;

    // Check on page load
    window.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const tabParam = urlParams.get('tab');
        if (tabParam) {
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

        const info = getDeepLinkTargetInfo();
        if (info && info.target) {
            setTimeout(() => {
                scrollToAndHighlight(info.target, info.isSession, info.focus);
            }, 250);
        }
    });

    window.addEventListener('hashchange', () => {
        const info = getDeepLinkTargetInfo();
        if (info && info.target) {
            scrollToAndHighlight(info.target, info.isSession, info.focus);
        }
    });
})();
</script>
