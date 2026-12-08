document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form-tes');

    if (!form) {
        return;
    }

    const radios = Array.from(form.querySelectorAll('.soal-radio'));
    const questionIds = new Set(radios.map((radio) => radio.dataset.soalId));
    const answeredCount = document.getElementById('answered-count');
    const progressBar = document.getElementById('progress-bar');
    const timerDisplay = document.getElementById('timer-display');
    const draftKey = `bk_riasec_draft_${form.dataset.userId || 'guest'}`;

    const saveDraft = () => {
        try {
            const draft = {};
            radios.forEach((radio) => {
                if (radio.checked && radio.dataset.soalId) {
                    draft[radio.dataset.soalId] = radio.value;
                }
            });
            localStorage.setItem(draftKey, JSON.stringify(draft));
        } catch {
            // Abaikan jika storage penuh/diblokir
        }
    };

    const restoreDraft = () => {
        try {
            const raw = localStorage.getItem(draftKey);
            if (!raw) return;
            const draft = JSON.parse(raw);
            if (!draft || typeof draft !== 'object') return;
            radios.forEach((radio) => {
                const sid = radio.dataset.soalId;
                if (sid && draft[sid] !== undefined && String(draft[sid]) === String(radio.value)) {
                    radio.checked = true;
                }
            });
        } catch {
            // Abaikan jika JSON corrupt
        }
    };

    const clearDraft = () => {
        try {
            localStorage.removeItem(draftKey);
        } catch {
            // Abaikan
        }
    };

    const updateProgress = () => {
        const answeredIds = new Set(
            radios
                .filter((radio) => radio.checked)
                .map((radio) => radio.dataset.soalId),
        );

        if (answeredCount) {
            answeredCount.textContent = answeredIds.size;
        }

        if (progressBar) {
            const progress = questionIds.size === 0
                ? 0
                : (answeredIds.size / questionIds.size) * 100;

            progressBar.style.width = `${progress}%`;
        }
    };

    form.addEventListener('change', (event) => {
        if (event.target.matches('.soal-radio')) {
            saveDraft();
            updateProgress();
        }
    });

    restoreDraft();
    updateProgress();

    let isSubmitting = false;
    let allowLeave = false;
    let pendingLeaveUrl = null;
    const confirmLeaveBtn = document.getElementById('confirm-leave-test');

    form.addEventListener('submit', () => {
        isSubmitting = true;
        clearDraft();
    });

    // Intersep klik tautan navigasi (sidebar/topbar) agar muncul pop-up peringatan
    document.addEventListener('click', (event) => {
        if (isSubmitting || allowLeave) {
            return;
        }

        const link = event.target.closest('a[href]');
        if (!link) {
            return;
        }

        const href = link.getAttribute('href') || '';
        if (
            href === '' ||
            href.startsWith('#') ||
            href.startsWith('javascript:') ||
            link.target === '_blank'
        ) {
            return;
        }

        event.preventDefault();
        pendingLeaveUrl = link.href;
        window.dispatchEvent(new CustomEvent('open-modal', { detail: 'peringatan-keluar' }));
    });

    if (confirmLeaveBtn) {
        confirmLeaveBtn.addEventListener('click', () => {
            allowLeave = true;
            window.dispatchEvent(new CustomEvent('close-modal', { detail: 'peringatan-keluar' }));
            if (pendingLeaveUrl) {
                window.location.href = pendingLeaveUrl;
            }
        });
    }

    // Peringatan bawaan browser jika tab ditutup atau di-refresh
    window.addEventListener('beforeunload', (event) => {
        if (isSubmitting || allowLeave) {
            return;
        }
        event.preventDefault();
        event.returnValue = '';
    });

    if (!timerDisplay) {
        return;
    }

    let remainingSeconds = 30 * 60;

    const renderTimer = () => {
        const minutes = Math.floor(remainingSeconds / 60).toString().padStart(2, '0');
        const seconds = (remainingSeconds % 60).toString().padStart(2, '0');

        timerDisplay.textContent = `${minutes}:${seconds}`;
    };

    renderTimer();

    const timerInterval = window.setInterval(() => {
        remainingSeconds -= 1;
        renderTimer();

        if (remainingSeconds <= 0) {
            window.clearInterval(timerInterval);
            isSubmitting = true;
            form.submit();
        }
    }, 1000);
});
