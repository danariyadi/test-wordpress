document.addEventListener('DOMContentLoaded', () => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Helper validasi satu input
    const validateField = (input) => {
        const group = input.closest('.form-group');
        const errorEl = group ? group.querySelector('.field-error') : null;
        const value = input.value.trim();
        let errorMsg = '';

        if (input.hasAttribute('required') && value === '') {
            errorMsg = 'Kolom ini wajib diisi.';
        } else if (input.type === 'email' && value !== '' && !emailRegex.test(value)) {
            errorMsg = 'Format email tidak valid (contoh: nama@perusahaan.com).';
        } else if (input.type === 'tel' && value !== '' && value.replace(/\D/g, '').length < 8) {
            errorMsg = 'Nomor HP minimal 8 digit angka.';
        }

        input.classList.toggle('is-invalid', errorMsg !== '');
        if (errorEl) {
            errorEl.textContent = errorMsg;
        }
        return errorMsg === '';
    };

    // Pasang validasi real-time saat pengguna mengetik / keluar dari kolom
    const attachLiveValidation = (form) => {
        form.querySelectorAll('input, textarea, select').forEach((field) => {
            field.addEventListener('blur', () => validateField(field));
            field.addEventListener('input', () => {
                if (field.classList.contains('is-invalid')) {
                    validateField(field);
                }
            });
        });
    };

    // 1. FORM SIDEBAR (Design 1.2)
    const sidebarForm = document.getElementById('sidebar-registration-form');
    if (sidebarForm) {
        attachLiveValidation(sidebarForm);
        sidebarForm.addEventListener('submit', (e) => {
            let isValid = true;
            sidebarForm.querySelectorAll('input[required], textarea[required]').forEach((field) => {
                if (!validateField(field)) isValid = false;
            });

            if (!isValid) {
                e.preventDefault();
                const firstInvalid = sidebarForm.querySelector('.is-invalid');
                if (firstInvalid) firstInvalid.focus();
                return;
            }

            const submitBtn = sidebarForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Mengirim...';
            }
        });
    }

    // 2. FORM MULTI-STEP 3 LANGKAH (Design 1.3)
    const multiForm = document.getElementById('multistep-registration-form');
    if (multiForm) {
        attachLiveValidation(multiForm);

        const steps = multiForm.querySelectorAll('.form-step');
        const stepBars = document.querySelectorAll('.step-bar');
        const counterText = document.getElementById('step-counter-text');
        const nameText = document.getElementById('step-name-text');
        const progressEl = document.querySelector('.step-progress');

        const goToStep = (targetStep) => {
            steps.forEach((stepEl) => {
                const isTarget = Number(stepEl.dataset.step) === targetStep;
                stepEl.classList.toggle('is-active', isTarget);
                if (isTarget && nameText) {
                    nameText.textContent = stepEl.dataset.stepLabel || '';
                }
            });

            stepBars.forEach((bar) => {
                const barStep = Number(bar.dataset.stepBar);
                bar.classList.toggle('is-active', barStep <= targetStep);
            });

            if (counterText) counterText.textContent = `Langkah ${targetStep} dari 3`;
            if (progressEl) progressEl.setAttribute('aria-valuenow', String(targetStep));
        };

        // Tombol Selanjutnya >
        multiForm.querySelectorAll('.btn-next-step').forEach((btn) => {
            btn.addEventListener('click', () => {
                const currentStepEl = btn.closest('.form-step');
                let stepValid = true;

                if (currentStepEl) {
                    currentStepEl.querySelectorAll('input, textarea, select').forEach((field) => {
                        if (!validateField(field)) stepValid = false;
                    });
                }

                if (stepValid) {
                    goToStep(Number(btn.dataset.next));
                }
            });
        });

        // Tombol < Kembali
        multiForm.querySelectorAll('.btn-prev-step').forEach((btn) => {
            btn.addEventListener('click', () => {
                goToStep(Number(btn.dataset.prev));
            });
        });

        // Submit akhir di Langkah 3
        multiForm.addEventListener('submit', (e) => {
            let allValid = true;
            multiForm.querySelectorAll('input[required]').forEach((field) => {
                if (!validateField(field)) allValid = false;
            });
            if (!allValid) {
                e.preventDefault();
                return;
            }
            const submitBtn = multiForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Mengirim...';
            }
        });
    }
});