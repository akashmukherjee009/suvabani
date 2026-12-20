<div class="modal fade" id="campaignShareModal" tabindex="-1" aria-labelledby="campaignShareModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="campaignShareModalLabel">Share campaign</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="campaignSharePreview" class="small text-muted mb-2"></p>
                <label for="campaignShareUrl" class="form-label">Campaign link</label>
                <div class="input-group">
                    <input id="campaignShareUrl" class="form-control" readonly>
                    <button type="button" class="btn btn-outline-primary" id="campaignCopyShareUrl">Copy link</button>
                </div>
                <label for="campaignShareMessage" class="form-label mt-3">Share message</label>
                <textarea id="campaignShareMessage" class="form-control" rows="8" readonly></textarea>
                <div class="d-flex gap-2 mt-3">
                    <a id="campaignWhatsAppShare" class="btn btn-success" target="_blank" rel="noopener noreferrer">
                        Share on WhatsApp
                    </a>
                    <a id="campaignFacebookShare" class="btn btn-primary" target="_blank" rel="noopener noreferrer">
                        Share on Facebook
                    </a>
                    <button type="button" class="btn btn-outline-primary" id="campaignCopyShareMessage">Copy message</button>
                </div>
                <small id="campaignCopyShareFeedback" class="d-block mt-2" role="status" aria-live="polite"></small>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(() => {
    const modalElement = document.getElementById('campaignShareModal');
    const urlInput = document.getElementById('campaignShareUrl');
    const messageInput = document.getElementById('campaignShareMessage');
    const whatsappLink = document.getElementById('campaignWhatsAppShare');
    const facebookLink = document.getElementById('campaignFacebookShare');
    const feedback = document.getElementById('campaignCopyShareFeedback');

    const showFallback = (title, message, url) => {
        const fullMessage = `${message}\n\n${url}`;
        document.getElementById('campaignSharePreview').textContent = title;
        urlInput.value = url;
        messageInput.value = fullMessage;
        whatsappLink.href = `https://wa.me/?text=${encodeURIComponent(fullMessage)}`;
        facebookLink.href = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`;
        feedback.textContent = '';
        bootstrap.Modal.getOrCreateInstance(modalElement).show();
    };

    document.addEventListener('click', async event => {
        const button = event.target.closest('[data-campaign-share]');
        if (!button) return;

        event.preventDefault();
        event.stopPropagation();

        const title = button.dataset.shareTitle || document.title;
        const url = button.dataset.shareUrl || window.location.href;
        const description = button.dataset.shareDescription || 'Your support can help us make a positive impact.';
        const message = [
            'Help SUVABANI FOUNDATION make a difference!',
            `❤️ Support ${title}`,
            description,
            '🙏 Your contribution can help us make a positive impact. Donate today and be part of this initiative.',
            'Donate • Share • Support ❤️',
        ].join('\n\n');

        if (typeof navigator.share === 'function') {
            try {
                await navigator.share({ title, text: message, url });
                return;
            } catch (error) {
                if (error && error.name === 'AbortError') return;
                console.error('Campaign sharing failed:', error);
            }
        }

        showFallback(title, message, url);
    });

    const copyText = async input => {
        input.focus();
        input.select();

        try {
            if (navigator.clipboard && window.isSecureContext) {
                try {
                    await navigator.clipboard.writeText(input.value);
                    feedback.className = 'text-success d-block mt-2';
                    feedback.textContent = input === urlInput ? 'Campaign link copied.' : 'Campaign message copied.';
                    return;
                } catch (error) {
                    console.warn('Modern clipboard access failed; trying the browser copy fallback.', error);
                }
            }
            if (!document.execCommand('copy')) {
                throw new Error('Clipboard access is unavailable.');
            }
            feedback.className = 'text-success d-block mt-2';
            feedback.textContent = input === urlInput ? 'Campaign link copied.' : 'Campaign message copied.';
        } catch (error) {
            console.error('Campaign content copy failed:', error);
            feedback.className = 'text-danger d-block mt-2';
            feedback.textContent = 'Could not copy automatically. The text is selected so you can copy it manually.';
        }
    };

    document.getElementById('campaignCopyShareUrl').addEventListener('click', () => copyText(urlInput));
    document.getElementById('campaignCopyShareMessage').addEventListener('click', () => copyText(messageInput));
})();
</script>
@endpush
