# N8N Messenger Workflow - Step by Step

## Workflow Overview
```
Facebook Webhook → Parse Message → Extract Customer Info → Send Auto-Reply → Store in N8N DB
```

---

## Step 1: Create New Workflow

1. Open N8N: `https://n8n.sdgh.info`
2. Click **+ New Workflow**
3. Name it: `Facebook Messenger Auto-Reply`
4. Click **Create**

---

## Step 2: Add Webhook Trigger Node

1. Click the **+** button in the canvas
2. Search for and add **Webhook** node
3. Configure:
   - **Method:** POST
   - **Path:** `/pharmacy-messenger`
   - **Response Code:** 200
4. Click **Save** to activate webhook
5. **Copy the full webhook URL** (shown in the node) - looks like:
   ```
   https://n8n.sdgh.info/webhook/pharmacy-messenger
   ```
   **Save this URL** - you'll need it for Facebook setup

---

## Step 3: Add Parse JSON Node

1. Connect a new node to Webhook
2. Search for **Code** (or **Function**)
3. Add a Code node to extract data
4. In the code editor, paste:

```javascript
// Parse Facebook webhook payload
const entry = $input.first().json.entry[0];
const messaging = entry.messaging[0];

return [{
  json: {
    senderId: messaging.sender.id,
    recipientId: messaging.recipient.id,
    messageText: messaging.message?.text || "",
    timestamp: messaging.timestamp,
    messageId: messaging.message?.mid,
    fullPayload: messaging
  }
}];
```

5. Click **Save**

---

## Step 4: Extract Customer Info

1. Add another **Code** node
2. Paste:

```javascript
const message = $input.first().json.messageText;

// Extract phone number pattern (adjust for your format)
const phoneMatch = message.match(/(\d{10,})/);
const phone = phoneMatch ? phoneMatch[1] : null;

// Extract name (simple: first word)
const words = message.split(' ');
const possibleName = words[0].length > 2 ? words[0] : null;

return [{
  json: {
    senderId: $input.first().json.senderId,
    messageText: message,
    extractedPhone: phone,
    extractedName: possibleName,
    timestamp: $input.first().json.timestamp
  }
}];
```

3. Click **Save**

---

## Step 5: Send Auto-Reply via Facebook

1. Add **HTTP Request** node
2. Configure:
   - **Method:** POST
   - **URL:** `https://graph.facebook.com/v18.0/me/messages`
   - **Authentication:** None
3. Click on **Headers** tab
4. Add header:
   - **Key:** `Content-Type`
   - **Value:** `application/json`
5. Click on **Body** tab
6. Select **Body as JSON** (toggle it on)
7. Paste:

```json
{
  "recipient": {
    "id": "{{ $node["Code"].json.senderId }}"
  },
  "message": {
    "text": "Hello! 👋 Thank you for reaching out to Sto. Niño De Casipit Hospital. We received your message and will respond shortly. For appointments, you can reply APPOINTMENT"
  },
  "access_token": "YOUR_FACEBOOK_ACCESS_TOKEN"
}
```

**Replace `YOUR_FACEBOOK_ACCESS_TOKEN`** with your actual token

8. Click **Save**

---

## Step 6: Store Message in N8N Database

1. Add **SQLite** node (or if you prefer, use **Execute Query** for MySQL)
2. For SQLite, configure:
   - **Execution Mode:** Insert
   - **Table:** Create a new table called `messenger_messages`
3. Click **Save** and let it create the table
4. Configure columns:
   - `sender_id` (text)
   - `message_text` (text)
   - `extracted_phone` (text)
   - `extracted_name` (text)
   - `timestamp` (datetime)
   - `created_at` (auto timestamp)

Or paste this SQL for **Execute Query**:

```sql
INSERT INTO messenger_messages 
  (sender_id, message_text, extracted_phone, extracted_name, timestamp, created_at)
VALUES
  ('{{ $node["Code1"].json.senderId }}', 
   '{{ $node["Code1"].json.messageText }}', 
   '{{ $node["Code2"].json.extractedPhone }}', 
   '{{ $node["Code2"].json.extractedName }}', 
   '{{ $node["Code1"].json.timestamp }}',
   NOW())
```

---

## Step 7: Add Error Handling

1. Add a **Catch** node to the HTTP Request node
2. This catches failures when sending replies
3. Add a **Slack** or **Email** node to notify you of errors (optional)

---

## Step 8: Test the Workflow

### Manual Test (within N8N):

1. Click **Test** at the top
2. Use this payload:

```json
{
  "entry": [{
    "messaging": [{
      "sender": {
        "id": "123456789"
      },
      "recipient": {
        "id": "PAGE_ID"
      },
      "message": {
        "mid": "mid.1234567890",
        "text": "Hi, I want to book an appointment, my phone is 09171234567"
      },
      "timestamp": 1629724000
    }]
  }]
}
```

3. Click **Run** and watch the execution

### Real Test (from Facebook):

1. Go to your Facebook Page
2. Open Messenger
3. Send a message to your page
4. Check if auto-reply comes back in 2-3 seconds
5. Check N8N logs for successful execution

---

## Step 9: Final Checklist

- [ ] Webhook URL is set and active
- [ ] Facebook access token is added to HTTP node
- [ ] Database table is created
- [ ] Manual test passes
- [ ] Real message test succeeds
- [ ] Message appears in database

---

## Common Issues & Fixes

| Problem | Solution |
|---------|----------|
| "Webhook returns 200 but nothing happens" | Activate workflow with toggle button at top |
| "Facebook says invalid token" | Get fresh token from Facebook Developer console |
| "Message not saved to DB" | Check database table exists and column names match |
| "No auto-reply sent" | Check HTTP node - verify access token and sender ID extraction |
| "Workflow times out" | Add timeout: 30s in HTTP node settings |

---

## Next Steps

After this basic workflow works, you can:

1. **Add appointment creation logic:**
   - If message contains "APPOINTMENT" keyword
   - Parse out date/time
   - Create appointment in your Laravel database

2. **Add more keywords:**
   - "SERVICES" → reply with services list
   - "HOURS" → reply with operating hours
   - "DOCTORS" → reply with doctor list

3. **Send rich messages:**
   - Instead of plain text, send formatted messages with buttons
   - Use Facebook's template system

4. **Integrate with Laravel:**
   - Instead of N8N SQLite, send data to your Laravel API endpoint
   - Create REST API route to receive messages

---

## Your N8N Workflow URL

Once activated, Facebook will POST to:
```
https://n8n.sdgh.info/webhook/pharmacy-messenger
```

This is what you'll configure in Facebook Developer Console.

---

## Questions?

If you need clarification on:
- Node configuration
- Expression syntax ({{ }})
- Database queries
- Facebook API details

Let me know and I'll help!
