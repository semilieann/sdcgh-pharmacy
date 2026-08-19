# Facebook Messenger to N8N Integration Guide

## Overview
Connect Facebook Messenger to N8N workflows for auto-replies and appointment creation.

---

## Step 1: Get N8N Webhook URL

1. Open N8N at `https://n8n.sdgh.info`
2. Create a new workflow (or edit existing)
3. Add **Webhook** trigger node
4. Configure:
   - **Method:** POST
   - **Path:** `/pharmacy-messenger` (or your preferred path)
   - Save and activate the workflow
5. Copy the **Webhook URL** - looks like:
   ```
   https://n8n.sdgh.info/webhook/pharmacy-messenger
   ```

---

## Step 2: Create Facebook App & Get Credentials

1. Go to [Facebook Developer Console](https://developers.facebook.com)
2. Go to **My Apps** → Select your app
3. Add **Messenger** product if not already added
4. Go to **Messenger → Settings**
5. Copy:
   - **Access Token** (generate if needed under Token Generation)
   - **Verify Token** (create any random string, e.g., `pharmacy_verify_token_2026`)

---

## Step 3: Set Webhook in Facebook App

1. In Facebook Developer Console, **Messenger → Settings**
2. Scroll to **Webhooks**
3. Click **Add Callback URL**
4. Enter:
   - **Callback URL:** `https://n8n.sdgh.info/webhook/pharmacy-messenger`
   - **Verify Token:** `pharmacy_verify_token_2026` (the one you created)
5. Click **Verify and Save**

---

## Step 4: Subscribe Webhook to Messages

1. In **Messenger → Settings → Webhooks**
2. Under **Select which fields your webhook should subscribe to:**
   - Check: ✅ **messages**
   - Check: ✅ **messaging_postbacks**
   - Check: ✅ **messaging_referrals**
3. Click **Save**
4. Under **App Roles**, select your Facebook Page and click **Subscribe**

---

## Step 5: Configure N8N Workflow

### Workflow Logic:

```
1. Webhook Trigger (receives message from Facebook)
   ↓
2. Extract Message Content
   ↓
3. Send Auto-Reply via Facebook API
   ↓
4. Create Appointment Task (optional)
   ↓
5. Store Message in Database
```

### N8N Nodes Setup:

**Node 1: Webhook (Trigger)**
- Method: POST
- Path: /pharmacy-messenger
- Output format: Raw

**Node 2: Parse Message Data**
```
Extract from webhook body:
- sender_id = entry[0].messaging[0].sender.id
- message_text = entry[0].messaging[0].message.text
- timestamp = entry[0].messaging[0].timestamp
```

**Node 3: Send Auto-Reply**
- Use **HTTP Request** node
- Method: POST
- URL: `https://graph.facebook.com/v18.0/me/messages`
- Headers:
  ```
  Authorization: Bearer {ACCESS_TOKEN}
  Content-Type: application/json
  ```
- Body:
  ```json
  {
    "recipient": {
      "id": "{{ $node.Webhook.json.entry[0].messaging[0].sender.id }}"
    },
    "message": {
      "text": "Thank you for your message! We'll get back to you soon. For appointments, reply with APPOINTMENT"
    }
  }
  ```

**Node 4: Create Appointment (if message contains "appointment")**
- Add SQL or REST node to create appointment in your database
- Use user's phone number or create task in Laravel

**Node 5: Send to Webhook (optional)**
- Send confirmation to your Laravel app API

---

## Step 6: Test Integration

1. Go to your Facebook Page
2. Open Messenger
3. Send test message: "Hello"
4. N8N should:
   - Receive the message
   - Send auto-reply back
   - Log in N8N execution history

---

## Step 7: Update Your Site Messenger Widget

If you want users to message FROM your website (not just Facebook):

Option A: **Embed Facebook Messenger Plugin**
```html
<div id="fb-root"></div>
<script>
  window.fbAsyncInit = function() {
    FB.init({
      appId      : 'YOUR_APP_ID',
      xfbml      : true,
      version    : 'v18.0'
    });
  };
</script>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v18.0&appId=YOUR_APP_ID&autoLogAppEvents=1"></script>

<!-- Messenger Chat Plugin -->
<div class="fb-customerchat" page_id="YOUR_PAGE_ID"></div>
```

Option B: **Manual Webhook to N8N**
```html
<form id="messenger-form">
  <input type="text" id="message" placeholder="Send message...">
  <button type="submit">Send</button>
</form>

<script>
document.getElementById('messenger-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const message = document.getElementById('message').value;
  
  await fetch('https://n8n.sdgh.info/webhook/pharmacy-messenger', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      message: message,
      source: 'website',
      timestamp: new Date().toISOString()
    })
  });
  
  document.getElementById('message').value = '';
});
</script>
```

---

## Environment Variables

Add to your Laravel `.env`:
```env
FACEBOOK_PAGE_ID=YOUR_PAGE_ID
FACEBOOK_ACCESS_TOKEN=YOUR_ACCESS_TOKEN
FACEBOOK_VERIFY_TOKEN=pharmacy_verify_token_2026
N8N_WEBHOOK_URL=https://n8n.sdgh.info/webhook/pharmacy-messenger
```

---

## Troubleshooting

| Issue | Solution |
|-------|----------|
| "Webhook URL does not respond" | N8N workflow not activated or webhook path mismatch |
| "Invalid verify token" | Check verify token matches in both Facebook & N8N |
| No messages received | Check Page is subscribed in Facebook webhook settings |
| Auto-reply not sending | Check Access Token is valid and has message permission |

---

## Next Steps

1. Configure N8N workflow with your specific business logic
2. Test with sample messages
3. Set up appointment creation database logic
4. Add message logging to your Laravel database
5. Configure auto-reply templates based on keywords

Need help with any specific N8N nodes?
