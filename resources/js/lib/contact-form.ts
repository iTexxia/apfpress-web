type ContactField = HTMLInputElement | HTMLTextAreaElement;

function prepareValidity(field: ContactField): void {
    field.setCustomValidity('');

    const value = field.value.trim();
    if (field.required && value.length === 0) {
        field.setCustomValidity(field.dataset.requiredMessage ?? 'This field is required.');
        return;
    }

    if (value.length > 0 && field.minLength > 0 && value.length < field.minLength) {
        field.setCustomValidity(field.dataset.minlengthMessage ?? `Enter at least ${field.minLength} characters.`);
    }
}

function fieldMessage(field: ContactField): string {
    const validity = field.validity;

    if (validity.valueMissing) return field.dataset.requiredMessage ?? 'This field is required.';
    if (validity.typeMismatch || validity.patternMismatch) return field.dataset.formatMessage ?? 'Enter a valid value.';
    if (validity.tooShort) return field.dataset.minlengthMessage ?? `Enter at least ${field.minLength} characters.`;
    if (validity.tooLong) return `Enter no more than ${field.maxLength} characters.`;

    return field.validationMessage || 'Check this field and try again.';
}

function showFieldState(field: ContactField): boolean {
    prepareValidity(field);

    const fieldWrapper = field.closest<HTMLElement>('.field');
    const error = document.getElementById(`${field.id}-error`);
    const valid = field.validity.valid;

    fieldWrapper?.classList.toggle('field-invalid', !valid);
    if (valid) field.removeAttribute('aria-invalid');
    else field.setAttribute('aria-invalid', 'true');

    if (error) {
        error.textContent = valid ? '' : fieldMessage(field);
        error.hidden = valid;
    }

    return valid;
}

export function initializeContactForms(): void {
    document.querySelectorAll<HTMLFormElement>('[data-contact-form]').forEach((form) => {
        const fields = Array.from(form.querySelectorAll<ContactField>('[data-contact-field]'));
        const summary = form.querySelector<HTMLElement>('[data-contact-error-summary]');

        const syncSummary = (): void => {
            if (summary && !fields.some((field) => field.getAttribute('aria-invalid') === 'true')) summary.hidden = true;
        };

        fields.forEach((field) => {
            field.addEventListener('invalid', (event) => {
                event.preventDefault();
                showFieldState(field);
            });
            field.addEventListener('input', () => {
                if (field.getAttribute('aria-invalid') === 'true') {
                    showFieldState(field);
                    syncSummary();
                }
            });
        });

        form.addEventListener('submit', (event) => {
            const invalidFields = fields.filter((field) => !showFieldState(field));
            if (invalidFields.length === 0) return;

            event.preventDefault();
            if (summary) summary.hidden = false;
            invalidFields[0].focus({ preventScroll: true });
            invalidFields[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
        });

        const firstServerError = fields.find((field) => field.getAttribute('aria-invalid') === 'true');
        if (firstServerError) {
            requestAnimationFrame(() => {
                firstServerError.focus({ preventScroll: true });
                firstServerError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        }
    });
}
