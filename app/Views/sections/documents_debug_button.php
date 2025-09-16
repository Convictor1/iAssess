<button id="debugDocumentBtn" class="btn btn-warning btn-sm" type="button">Debug Document</button>
<script>
    document.getElementById('debugDocumentBtn').addEventListener('click', async () => {
        const docId = prompt('Enter Document ID to debug:');
        if (!docId) return alert('Document ID is required');
        try {
            const response = await fetch(`<?= base_url('owner/documents/debug/') ?>${docId}`, {
                credentials: 'include'
            });
            if (!response.ok) throw new Error('Failed to fetch debug info');
            const data = await response.json();
            alert(JSON.stringify(data, null, 2));
        } catch (e) {
            alert('Error: ' + e.message);
        }
    });
</script>