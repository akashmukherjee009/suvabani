<div class="modal fade" id="campaignShareModal" tabindex="-1" aria-labelledby="campaignShareModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="campaignShareModalLabel">Share campaign</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="campaignSharePreview" class="small text-muted mb-2"></p>
                <label for="campaignShareMessage" class="form-label">Share message</label>
                <textarea id="campaignShareMessage" class="form-control" rows="8" readonly></textarea>
                <div class="d-flex gap-2 mt-3">
                    <a id="campaignWhatsAppShare" class="btn btn-success" target="_blank" rel="noopener noreferrer">
                        Share on WhatsApp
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
    const messageInput = document.getElementById('campaignShareMessage');
    const whatsappLink = document.getElementById('campaignWhatsAppShare');
    const feedback = document.getElementById('campaignCopyShareFeedback');

    const showFallback = (title, message, url) => {
        const fullMessage = `${message}\n\n${url}`;
        document.getElementById('campaignSharePreview').textContent = title;
        messageInput.value = fullMessage;
        whatsappLink.href = `https://wa.me/?text=${encodeURIComponent(fullMessage)}`;
        feedback.textContent = '';
        bootstrap.Modal.getOrCreateInstance(modalElement).show();
    };

    document.addEventListener('click', async event => {
        const button = event.target.closest('[data-campaign-share]');
        if (!button) return;

        event.preventDefault();
        event.stopPropagation();

        const title = button.dataset.shareTitle || document.title;
        const beneficiary = button.dataset.shareBeneficiary;
        const location = button.dataset.shareLocation;
        const description = button.dataset.shareDescription;
        const message = [
            `💔 ${title}`,
            beneficiary ? `Supporting ${beneficiary}${location ? ` from ${location}` : ''}` : (location ? `Location: ${location}` : ''),
            description,
            `🙏 Your support can help us reach our goal of ₹${button.dataset.shareGoal}.`,
            'Donate • Share • Make a Difference ❤️',
        ].filter(Boolean).join('\n\n');
        const url = button.dataset.shareUrl || window.location.href;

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

    document.getElementById('campaignCopyShareMessage').addEventListener('click', async () => {
        messageInput.focus();
        messageInput.select();

        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(messageInput.value);
            } else if (!document.execCommand('copy')) {
                throw new Error('Clipboard access is unavailable.');
            }
            feedback.className = 'text-success d-block mt-2';
            feedback.textContent = 'Campaign message and link copied.';
        } catch (error) {
            console.error('Campaign message copy failed:', error);
            feedback.className = 'text-danger d-block mt-2';
            feedback.textContent = 'Could not copy automatically. The message is selected so you can copy it manually.';
        }
    });
})();
</script>
@endpush
