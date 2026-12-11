/**
 * TECHNEWS - Simple progressive JavaScript helpers
 */
document.addEventListener('DOMContentLoaded', () => {
    const navToggle = document.querySelector('[data-nav-toggle]');
    const navPanel = document.querySelector('[data-nav-panel]');
    if (navToggle && navPanel) {
        navToggle.addEventListener('click', () => {
            const expanded = navToggle.getAttribute('aria-expanded') === 'true';
            navToggle.setAttribute('aria-expanded', String(!expanded));
            navPanel.classList.toggle('is-open', !expanded);
        });
    }

    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.textContent = isHidden ? 'Hide' : 'Show';
        });
    });

    const slugSource = document.querySelector('[data-slug-source]');
    const slugTarget = document.querySelector('[data-slug-target]');
    if (slugSource && slugTarget) {
        let userEditedSlug = slugTarget.value.trim().length > 0;
        slugTarget.addEventListener('input', () => {
            userEditedSlug = slugTarget.value.trim().length > 0;
        });
        slugSource.addEventListener('input', () => {
            if (userEditedSlug) return;
            slugTarget.value = slugSource.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        });
    }

    const imageInput = document.querySelector('[data-image-input]');
    const imagePreview = document.querySelector('[data-image-preview]');
    const previewContainer = document.querySelector('[data-image-preview-wrap]');
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', () => {
            const file = imageInput.files && imageInput.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                if (e.target && typeof e.target.result === 'string') {
                    imagePreview.src = e.target.result;
                    if (previewContainer) previewContainer.hidden = false;
                }
            };
            reader.readAsDataURL(file);
        });
    }
});
