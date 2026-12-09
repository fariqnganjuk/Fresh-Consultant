document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('full-registration-form');
    if (!form) {
        return;
    }

    const panels = Array.from(form.querySelectorAll('[data-step-panel]'));
    const indicators = Array.from(document.querySelectorAll('[data-step-indicator]'));

    const pelatihanSelect = document.getElementById('reg-pelatihan-id');
    const metodeSelect = document.getElementById('reg-metode');
    const jadwalInput = document.getElementById('reg-jadwal');
    const qtyInput = document.getElementById('reg-jumlah-peserta');
    const companyInput = document.getElementById('reg-perusahaan');
    const picNameInput = document.getElementById('reg-pic-nama');
    const picEmailInput = document.getElementById('reg-pic-email');
    const picPhoneInput = document.getElementById('reg-pic-telepon');
    const consentCheck = document.getElementById('reg-consent-check');

    const participantsContainer = document.getElementById('reg-participants-list');
    const copyPicBtn = document.getElementById('copy-pic-to-first');

    let currentStep = parseInt(form.dataset.initialStep || '1', 10) || 1;
    let jadwalManuallyEdited = false;

    const formatRupiah = (amount) => {
        if (!amount || amount <= 0) {
            return 'Hubungi Kami';
        }
        return `Rp ${new Intl.NumberFormat('id-ID').format(amount)}`;
    };

    const getSelectedTraining = () => {
        if (!pelatihanSelect) {
            return {
                id: '',
                title: 'Belum memilih pelatihan',
                harga: 0,
                hargaLabel: '-',
                tanggal: '-',
                metode: '-',
                lokasi: '-',
            };
        }
        const opt = pelatihanSelect.options[pelatihanSelect.selectedIndex];
        if (!opt || !opt.value) {
            return {
                id: '',
                title: 'Belum memilih pelatihan',
                harga: 0,
                hargaLabel: '-',
                tanggal: '-',
                metode: '-',
                lokasi: '-',
            };
        }
        return {
            id: opt.value,
            title: opt.dataset.title || opt.textContent.trim(),
            harga: parseInt(opt.dataset.harga || '0', 10) || 0,
            hargaLabel: opt.dataset.hargaLabel || 'Hubungi Kami',
            tanggal: opt.dataset.tanggal || 'Jadwal Fleksibel',
            metode: opt.dataset.metode || '-',
            lokasi: opt.dataset.lokasi || '-',
        };
    };

    const getQty = () => {
        const raw = parseInt(qtyInput ? qtyInput.value : '1', 10);
        if (Number.isNaN(raw)) {
            return 1;
        }
        return Math.max(1, Math.min(100, raw));
    };

    const setFieldError = (inputEl, message) => {
        if (!inputEl) {
            return;
        }
        const group = inputEl.closest('.form-group, .reg-consent');
        const errSpan = group ? group.querySelector('.field-error') : null;
        if (message) {
            inputEl.setAttribute('aria-invalid', 'true');
            if (errSpan) {
                errSpan.textContent = message;
            }
        } else {
            inputEl.removeAttribute('aria-invalid');
            if (errSpan) {
                errSpan.textContent = '';
            }
        }
    };

    const isValidEmail = (email) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    const isValidPhone = (phone) => {
        const digits = phone.replace(/\D+/g, '');
        return digits.length >= 8 && digits.length <= 16;
    };

    // Build dynamic participant cards while preserving existing entered values
    const syncParticipantCards = () => {
        if (!participantsContainer) {
            return;
        }

        const targetCount = getQty();
        const existingCards = Array.from(participantsContainer.querySelectorAll('.participant-card'));
        const savedValues = existingCards.map((card) => ({
            nama: card.querySelector('input[name="peserta_nama[]"]')?.value || '',
            jabatan: card.querySelector('input[name="peserta_jabatan[]"]')?.value || '',
            email: card.querySelector('input[name="peserta_email[]"]')?.value || '',
            telepon: card.querySelector('input[name="peserta_telepon[]"]')?.value || '',
        }));

        participantsContainer.innerHTML = '';

        for (let i = 0; i < targetCount; i += 1) {
            const num = i + 1;
            const prev = savedValues[i] || { nama: '', jabatan: '', email: '', telepon: '' };

            const card = document.createElement('div');
            card.className = 'participant-card';
            card.dataset.participantIndex = String(i);

            const title = document.createElement('h4');
            title.className = 'participant-card__title';
            title.textContent = `Peserta #${num}`;
            card.appendChild(title);

            const grid = document.createElement('div');
            grid.className = 'reg-fields-grid';

            const fields = [
                {
                    id: `peserta-nama-${num}`,
                    name: 'peserta_nama[]',
                    label: 'Nama Lengkap',
                    type: 'text',
                    required: true,
                    value: prev.nama,
                    placeholder: 'Nama lengkap peserta',
                },
                {
                    id: `peserta-jabatan-${num}`,
                    name: 'peserta_jabatan[]',
                    label: 'Jabatan / Divisi',
                    type: 'text',
                    required: false,
                    value: prev.jabatan,
                    placeholder: 'Contoh: HSE Staff',
                },
                {
                    id: `peserta-email-${num}`,
                    name: 'peserta_email[]',
                    label: 'Email Peserta',
                    type: 'email',
                    required: true,
                    value: prev.email,
                    placeholder: 'peserta@perusahaan.co.id',
                },
                {
                    id: `peserta-telepon-${num}`,
                    name: 'peserta_telepon[]',
                    label: 'No. Telepon / WhatsApp',
                    type: 'tel',
                    required: false,
                    value: prev.telepon,
                    placeholder: '08xxxxxxxxxx',
                },
            ];

            fields.forEach((f) => {
                const group = document.createElement('div');
                group.className = 'form-group';

                const label = document.createElement('label');
                label.setAttribute('for', f.id);
                label.textContent = `${f.label} `;
                if (f.required) {
                    const req = document.createElement('span');
                    req.className = 'req';
                    req.textContent = '*';
                    label.appendChild(req);
                }

                const input = document.createElement('input');
                input.id = f.id;
                input.type = f.type;
                input.name = f.name;
                input.value = f.value;
                input.placeholder = f.placeholder;
                if (f.required) {
                    input.required = true;
                }

                const err = document.createElement('span');
                err.className = 'field-error';
                err.setAttribute('role', 'alert');

                group.appendChild(label);
                group.appendChild(input);
                group.appendChild(err);
                grid.appendChild(group);
            });

            card.appendChild(grid);
            participantsContainer.appendChild(card);
        }
    };

    const updateLiveSummary = () => {
        const training = getSelectedTraining();
        const qty = getQty();
        const jadwalText = (jadwalInput && jadwalInput.value.trim()) ? jadwalInput.value.trim() : training.tanggal;
        const metodeText = (metodeSelect && metodeSelect.value) ? metodeSelect.value : training.metode;
        const companyText = (companyInput && companyInput.value.trim()) ? companyInput.value.trim() : '-';

        const setText = (id, text) => {
            const el = document.getElementById(id);
            if (el) {
                el.textContent = text;
            }
        };

        setText('summary-title', training.title);
        setText('summary-jadwal', jadwalText || '-');
        setText('summary-metode', metodeText || '-');
        setText('summary-lokasi', training.lokasi || '-');
        setText('summary-perusahaan', companyText);
        setText('summary-peserta', `${qty} Orang`);
        setText('summary-unit-price', training.id ? training.hargaLabel : '-');

        if (!training.id) {
            setText('summary-total-price', '-');
        } else if (training.harga > 0) {
            setText('summary-total-price', formatRupiah(training.harga * qty));
        } else {
            setText('summary-total-price', training.hargaLabel);
        }
    };

    const populateStep3Review = () => {
        const training = getSelectedTraining();
        const qty = getQty();
        const jadwalText = (jadwalInput && jadwalInput.value.trim()) ? jadwalInput.value.trim() : training.tanggal;
        const metodeText = (metodeSelect && metodeSelect.value) ? metodeSelect.value : (training.metode || '-');

        const setText = (id, text) => {
            const el = document.getElementById(id);
            if (el) {
                el.textContent = text;
            }
        };

        setText('review-pelatihan', training.title);
        setText('review-jadwal', jadwalText || '-');
        setText('review-metode', metodeText || '-');
        setText('review-lokasi', training.lokasi || '-');
        setText('review-perusahaan', companyInput ? companyInput.value.trim() : '-');
        setText('review-pic-nama', picNameInput ? picNameInput.value.trim() : '-');
        setText('review-pic-email', picEmailInput ? picEmailInput.value.trim() : '-');
        setText('review-pic-telepon', picPhoneInput ? picPhoneInput.value.trim() : '-');
        setText('review-jumlah-peserta', String(qty));

        if (training.harga > 0) {
            setText('review-price-breakdown', `${formatRupiah(training.harga)} × ${qty} peserta`);
            setText('review-total-harga', formatRupiah(training.harga * qty));
        } else {
            setText('review-price-breakdown', 'Biaya dikonfirmasi tim konsultan');
            setText('review-total-harga', training.hargaLabel);
        }

        const reviewList = document.getElementById('review-peserta-list');
        if (reviewList && participantsContainer) {
            reviewList.innerHTML = '';
            const cards = Array.from(participantsContainer.querySelectorAll('.participant-card'));
            cards.forEach((card) => {
                const name = card.querySelector('input[name="peserta_nama[]"]')?.value.trim() || '-';
                const role = card.querySelector('input[name="peserta_jabatan[]"]')?.value.trim() || '';
                const email = card.querySelector('input[name="peserta_email[]"]')?.value.trim() || '-';
                const phone = card.querySelector('input[name="peserta_telepon[]"]')?.value.trim() || '';

                const li = document.createElement('li');
                let detail = name;
                if (role) {
                    detail += ` (${role})`;
                }
                detail += ` — ${email}`;
                if (phone) {
                    detail += ` | ${phone}`;
                }
                li.textContent = detail;
                reviewList.appendChild(li);
            });
        }
    };

    const validateStep = (step) => {
        let firstInvalid = null;
        const markInvalid = (el, msg) => {
            setFieldError(el, msg);
            if (!firstInvalid) {
                firstInvalid = el;
            }
        };

        if (step === 1) {
            if (!pelatihanSelect || !pelatihanSelect.value) {
                markInvalid(pelatihanSelect, 'Silakan pilih program pelatihan terlebih dahulu.');
            } else {
                setFieldError(pelatihanSelect, '');
            }

            if (!jadwalInput || !jadwalInput.value.trim()) {
                markInvalid(jadwalInput, 'Jadwal pelaksanaan wajib diisi.');
            } else {
                setFieldError(jadwalInput, '');
            }

            const rawQty = parseInt(qtyInput ? qtyInput.value : '0', 10);
            if (Number.isNaN(rawQty) || rawQty < 1 || rawQty > 100) {
                markInvalid(qtyInput, 'Jumlah peserta harus antara 1 hingga 100 orang.');
            } else {
                setFieldError(qtyInput, '');
            }
        }

        if (step === 2) {
            if (!companyInput || !companyInput.value.trim()) {
                markInvalid(companyInput, 'Nama perusahaan atau instansi wajib diisi.');
            } else {
                setFieldError(companyInput, '');
            }

            if (!picNameInput || !picNameInput.value.trim()) {
                markInvalid(picNameInput, 'Nama lengkap PIC wajib diisi.');
            } else {
                setFieldError(picNameInput, '');
            }

            if (!picEmailInput || !isValidEmail(picEmailInput.value.trim())) {
                markInvalid(picEmailInput, 'Masukkan alamat email PIC yang valid.');
            } else {
                setFieldError(picEmailInput, '');
            }

            if (!picPhoneInput || !isValidPhone(picPhoneInput.value.trim())) {
                markInvalid(picPhoneInput, 'Masukkan nomor telepon / WhatsApp yang valid (8–16 digit).');
            } else {
                setFieldError(picPhoneInput, '');
            }

            if (participantsContainer) {
                const cards = Array.from(participantsContainer.querySelectorAll('.participant-card'));
                cards.forEach((card) => {
                    const pName = card.querySelector('input[name="peserta_nama[]"]');
                    const pEmail = card.querySelector('input[name="peserta_email[]"]');
                    const pPhone = card.querySelector('input[name="peserta_telepon[]"]');

                    if (!pName || !pName.value.trim()) {
                        markInvalid(pName, 'Nama peserta wajib diisi.');
                    } else {
                        setFieldError(pName, '');
                    }

                    if (!pEmail || !isValidEmail(pEmail.value.trim())) {
                        markInvalid(pEmail, 'Email peserta tidak valid.');
                    } else {
                        setFieldError(pEmail, '');
                    }

                    if (pPhone && pPhone.value.trim() !== '' && !isValidPhone(pPhone.value.trim())) {
                        markInvalid(pPhone, 'Nomor telepon peserta harus 8–16 digit.');
                    } else if (pPhone) {
                        setFieldError(pPhone, '');
                    }
                });
            }
        }

        if (step === 3) {
            if (!consentCheck || !consentCheck.checked) {
                markInvalid(consentCheck, 'Centang persetujuan konfirmasi data sebelum mengirim pendaftaran.');
            } else {
                setFieldError(consentCheck, '');
            }
        }

        if (firstInvalid) {
            firstInvalid.focus();
            return false;
        }

        return true;
    };

    const goToStep = (targetStep) => {
        currentStep = targetStep;

        panels.forEach((panel) => {
            const stepNum = parseInt(panel.dataset.stepPanel || '1', 10);
            const active = stepNum === currentStep;
            panel.classList.toggle('is-active', active);
            panel.hidden = !active;
        });

        indicators.forEach((indicator) => {
            const stepNum = parseInt(indicator.dataset.stepIndicator || '1', 10);
            indicator.classList.toggle('is-active', stepNum === currentStep);
            indicator.classList.toggle('is-completed', stepNum < currentStep);
            if (stepNum === currentStep) {
                indicator.setAttribute('aria-current', 'step');
            } else {
                indicator.removeAttribute('aria-current');
            }
        });

        if (currentStep === 3) {
            populateStep3Review();
        }

        updateLiveSummary();
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    // Event bindings
    if (pelatihanSelect) {
        pelatihanSelect.addEventListener('change', () => {
            const training = getSelectedTraining();
            if (jadwalInput && (!jadwalManuallyEdited || !jadwalInput.value.trim())) {
                jadwalInput.value = training.id ? training.tanggal : '';
            }
            if (metodeSelect && training.metode) {
                const firstMetode = training.metode.split(',')[0].trim();
                const matchOption = Array.from(metodeSelect.options).find(
                    (opt) => opt.value.toLowerCase() === firstMetode.toLowerCase()
                );
                if (matchOption) {
                    metodeSelect.value = matchOption.value;
                }
            }
            setFieldError(pelatihanSelect, '');
            updateLiveSummary();
        });
    }

    if (jadwalInput) {
        jadwalInput.addEventListener('input', () => {
            jadwalManuallyEdited = jadwalInput.value.trim() !== '';
            setFieldError(jadwalInput, '');
            updateLiveSummary();
        });
    }

    if (metodeSelect) {
        metodeSelect.addEventListener('change', updateLiveSummary);
    }

    if (companyInput) {
        companyInput.addEventListener('input', () => {
            setFieldError(companyInput, '');
            updateLiveSummary();
        });
    }

    if (qtyInput) {
        const handleQtyChange = () => {
            const clamped = getQty();
            if (String(clamped) !== qtyInput.value && qtyInput.value !== '') {
                qtyInput.value = String(clamped);
            }
            syncParticipantCards();
            updateLiveSummary();
        };

        qtyInput.addEventListener('change', handleQtyChange);
        qtyInput.addEventListener('input', () => {
            if (qtyInput.value !== '') {
                syncParticipantCards();
                updateLiveSummary();
            }
        });
    }

    form.querySelectorAll('[data-qty-step]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const delta = parseInt(btn.dataset.qtyStep || '0', 10);
            const nextVal = Math.max(1, Math.min(100, getQty() + delta));
            if (qtyInput) {
                qtyInput.value = String(nextVal);
                syncParticipantCards();
                updateLiveSummary();
            }
        });
    });

    if (copyPicBtn && participantsContainer) {
        copyPicBtn.addEventListener('click', () => {
            const firstCard = participantsContainer.querySelector('.participant-card');
            if (!firstCard) {
                return;
            }
            const firstNama = firstCard.querySelector('input[name="peserta_nama[]"]');
            const firstEmail = firstCard.querySelector('input[name="peserta_email[]"]');
            const firstPhone = firstCard.querySelector('input[name="peserta_telepon[]"]');

            if (firstNama && picNameInput) {
                firstNama.value = picNameInput.value.trim();
                setFieldError(firstNama, '');
            }
            if (firstEmail && picEmailInput) {
                firstEmail.value = picEmailInput.value.trim();
                setFieldError(firstEmail, '');
            }
            if (firstPhone && picPhoneInput) {
                firstPhone.value = picPhoneInput.value.trim();
                setFieldError(firstPhone, '');
            }
        });
    }

    form.querySelectorAll('[data-next-step]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextStep = parseInt(btn.dataset.nextStep || '2', 10);
            if (validateStep(currentStep)) {
                if (currentStep === 1) {
                    syncParticipantCards();
                }
                goToStep(nextStep);
            }
        });
    });

    form.querySelectorAll('[data-prev-step]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const prevStep = parseInt(btn.dataset.prevStep || '1', 10);
            goToStep(prevStep);
        });
    });

    let isSubmitting = false;

    form.addEventListener('submit', (event) => {
        if (isSubmitting) {
            event.preventDefault();
            return;
        }

        const step1Ok = validateStep(1);
        if (!step1Ok) {
            event.preventDefault();
            goToStep(1);
            return;
        }
        const step2Ok = validateStep(2);
        if (!step2Ok) {
            event.preventDefault();
            goToStep(2);
            return;
        }
        const step3Ok = validateStep(3);
        if (!step3Ok) {
            event.preventDefault();
            goToStep(3);
            return;
        }

        isSubmitting = true;
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Mengirim Pendaftaran...';
        }
    });

    updateLiveSummary();
});
