/**
 * Shiva Sadhana — Client-Side Validation & AJAX Form Submission
 */
(function () {
    'use strict';

    function setFieldError(field, message) {
        var wrap = field.closest('.ss-field');
        field.classList.add('is-invalid');
        if (wrap) {
            wrap.classList.add('has-error');
            var errEl = wrap.querySelector('.ss-field-error');
            if (errEl && message) {
                errEl.textContent = message;
            }
        }
    }

    function clearFieldError(field) {
        var wrap = field.closest('.ss-field');
        field.classList.remove('is-invalid');
        if (wrap) {
            wrap.classList.remove('has-error');
        }
    }

    function isValidEmail(val) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val.trim());
    }

    function isValidPhone(val) {
        var digits = val.replace(/[^\d]/g, '');
        return digits.length >= 7 && digits.length <= 15 && /^[+\d\s().-]+$/.test(val.trim());
    }

    function validateForm(form) {
        var valid = true;
        var firstInvalid = null;

        var fields = form.querySelectorAll('input, select, textarea');
        fields.forEach(function (field) {
            if (field.name && field.name.indexOf('ss_hp') === 0) return;
            clearFieldError(field);

            var val = (field.value || '').trim();
            var isReq = field.hasAttribute('required') || field.getAttribute('data-required') === 'true';

            if (isReq && field.type !== 'checkbox' && field.type !== 'radio' && !val) {
                setFieldError(field, 'This field is required.');
                valid = false;
                if (!firstInvalid) firstInvalid = field;
                return;
            }

            if (val && field.type === 'email' && !isValidEmail(val)) {
                setFieldError(field, 'Please enter a valid email address.');
                valid = false;
                if (!firstInvalid) firstInvalid = field;
                return;
            }

            if (val && (field.type === 'tel' || field.getAttribute('data-validate') === 'phone') && !isValidPhone(val)) {
                setFieldError(field, 'Please enter a valid phone number (7–15 digits).');
                valid = false;
                if (!firstInvalid) firstInvalid = field;
                return;
            }

            if (val && field.type === 'number') {
                var minAttr = field.getAttribute('min');
                if (minAttr !== null && Number(val) < Number(minAttr)) {
                    setFieldError(field, 'Value must be at least ' + minAttr + '.');
                    valid = false;
                    if (!firstInvalid) firstInvalid = field;
                    return;
                }
            }
        });

        // Accommodation date validation: Check-out must be strictly after Check-in
        var checkIn = form.querySelector('input[name="check_in_date"]');
        var checkOut = form.querySelector('input[name="check_out_date"]');
        if (checkIn && checkOut && checkIn.value && checkOut.value) {
            if (checkOut.value <= checkIn.value) {
                setFieldError(checkOut, 'Check-out date must be after check-in date.');
                valid = false;
                if (!firstInvalid) firstInvalid = checkOut;
            }
        }

        // Shraddha Kriya: at least one service or food note? Validate "Other" specify if checked
        var otherCheckbox = form.querySelector('input[name="services[]"][value="other"]');
        var otherText = form.querySelector('input[name="other_service_detail"]');
        if (otherCheckbox && otherCheckbox.checked && otherText && !otherText.value.trim()) {
            setFieldError(otherText, 'Please specify the other service.');
            valid = false;
            if (!firstInvalid) firstInvalid = otherText;
        }

        // Sadhana Squad: require at least one content category checkbox if group marked required
        var squadCategories = form.querySelectorAll('input[name="content_categories[]"]');
        if (squadCategories.length > 0) {
            var anyChecked = Array.prototype.some.call(squadCategories, function (cb) { return cb.checked; });
            var groupErr = form.querySelector('#ss-squad-cat-error');
            if (!anyChecked) {
                valid = false;
                if (groupErr) {
                    groupErr.style.display = 'block';
                    groupErr.textContent = 'Please select at least one content category.';
                }
            } else if (groupErr) {
                groupErr.style.display = 'none';
            }
        }

        if (firstInvalid) {
            firstInvalid.focus();
        }
        return valid;
    }

    document.addEventListener('DOMContentLoaded', function () {
        var forms = document.querySelectorAll('.ss-ajax-form');
        if (!forms.length) return;

        forms.forEach(function (form) {
            // Clear field error on input
            form.addEventListener('input', function (e) {
                if (e.target.matches('input, select, textarea')) {
                    clearFieldError(e.target);
                }
            });

            form.addEventListener('submit', function (e) {
                e.preventDefault();

                var alertBox = form.querySelector('.ss-form-feedback');
                if (alertBox) {
                    alertBox.innerHTML = '';
                }

                if (!validateForm(form)) {
                    if (alertBox) {
                        alertBox.innerHTML = '<div class="ss-alert ss-alert-error" role="alert">Please review the highlighted fields and try again.</div>';
                    }
                    return;
                }

                if (typeof shivaSadhanaForms === 'undefined' || !shivaSadhanaForms.ajaxUrl) {
                    form.submit();
                    return;
                }

                var submitBtn = form.querySelector('button[type="submit"]');
                var originalText = submitBtn ? submitBtn.textContent : '';
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Submitting...';
                }

                var formData = new FormData(form);
                formData.append('action', 'ss_handle_form_submission');

                fetch(shivaSadhanaForms.ajaxUrl, {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin'
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data && data.success) {
                        if (alertBox) {
                            alertBox.innerHTML = '<div class="ss-alert ss-alert-success" role="status">' + data.data.message + '</div>';
                            alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                        }
                        form.reset();
                        form.dispatchEvent(new CustomEvent('ss:formSuccess', { detail: data.data }));
                    } else {
                        var errMsg = (data && data.data && data.data.message) ? data.data.message : 'Unable to submit your request. Please check your entries.';
                        if (data && data.data && data.data.fields) {
                            Object.keys(data.data.fields).forEach(function (fieldName) {
                                var target = form.querySelector('[name="' + fieldName + '"]');
                                if (target) {
                                    setFieldError(target, data.data.fields[fieldName]);
                                }
                            });
                        }
                        if (alertBox) {
                            alertBox.innerHTML = '<div class="ss-alert ss-alert-error" role="alert">' + errMsg + '</div>';
                            alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                        }
                    }
                })
                .catch(function () {
                    if (alertBox) {
                        alertBox.innerHTML = '<div class="ss-alert ss-alert-error" role="alert">A network error occurred. Please try again.</div>';
                    }
                })
                .finally(function () {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalText;
                    }
                });
            });
        });
    });
})();
