{{-- Sends a chat message to the site, which forwards it to n8n. Resolves to the reply text, or rejects if it was not delivered. --}}
<script>
    window.sendChatMessage = function (text) {
        return fetch(@json(route('frontend.chat.send', [], false)), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': @json(csrf_token())
            },
            body: JSON.stringify({ message: text })
        }).then(function (response) {
            if (!response.ok) {
                throw new Error('Chat message not delivered (' + response.status + ')');
            }
            return response.json();
        }).then(function (data) {
            return data.reply || 'Thanks for your message! Our team has received it.';
        });
    };
</script>
