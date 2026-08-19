// ============================================================
// IMPROVED DATA EXTRACTION FOR DLASH RESCHEDULE/CANCELLATION
// Enhanced with better logging and customer name extraction
// ============================================================

// 1. Safely fetch raw text from AI Agent5 (primary node)
let rawText = "";
try {
  rawText = $('AI Agent5').first().json.output;
} catch (err) {
  try {
    rawText = $('AI Agent9').first().json.output;
  } catch (e) {
    try {
      rawText = $('AI Agent').first().json.output;
    } catch (e2) {
      rawText = $input.first().json.output || ""; 
    }
  }
}

// 2. Initialize extracted data structure
let extractedData = {
  event_id: "",
  customer_name: "",
  salon_location: "",
  intent: "GENERAL",
  service_style: "",
  user_reply: "",
  user_message: "",
  hitl_message: "",
  old_date_time: "",
  new_date_time: ""
};

// Debug logging
console.log("=== EXTRACTION START ===");
console.log("Raw output type:", typeof rawText);
console.log("Raw output:", JSON.stringify(rawText).substring(0, 200));

// 3. Parse the JSON output safely
try {
  let parsed = {};
  
  // Try to parse as object first, then as string
  if (typeof rawText === 'object') {
    parsed = rawText;
    console.log("Parsed as object");
  } else if (typeof rawText === 'string') {
    // Try regex match for JSON block
    const jsonMatch = rawText.match(/\{[\s\S]*\}/);
    if (jsonMatch && jsonMatch[0]) {
      parsed = JSON.parse(jsonMatch[0]);
      console.log("Parsed from regex match");
    } else {
      // Direct parse attempt
      parsed = JSON.parse(rawText.trim());
      console.log("Parsed direct");
    }
  }
  
  console.log("Parsed keys:", Object.keys(parsed));
  
  // 4. Extract all available fields from top level
  extractedData.intent = parsed.intent || "GENERAL";
  extractedData.service_style = parsed.service || parsed.service_style || "";
  extractedData.user_reply = parsed.generated_reply || "";
  extractedData.user_message = parsed.user_message || "";
  
  // Extract customer_name directly if available at top level
  if (parsed.customer_name) {
    extractedData.customer_name = parsed.customer_name;
    console.log("Customer name from top level:", extractedData.customer_name);
  }
  
  // Extract salon_location directly if available at top level
  if (parsed.salon_location) {
    extractedData.salon_location = parsed.salon_location;
    console.log("Salon location from top level:", extractedData.salon_location);
  }
  
  // 5. Parse hitl_message if it's a stringified JSON
  if (parsed.hitl_message) {
    console.log("hitl_message found, type:", typeof parsed.hitl_message);
    
    if (typeof parsed.hitl_message === 'string') {
      try {
        const hitlData = JSON.parse(parsed.hitl_message);
        
        // Extract customer name from hitl_message
        if (hitlData.customer_name) {
          extractedData.customer_name = hitlData.customer_name;
          console.log("Customer name from hitl_message:", extractedData.customer_name);
        }
        
        // Extract salon location from hitl_message
        if (hitlData.salon_location) {
          extractedData.salon_location = hitlData.salon_location;
          console.log("Salon location from hitl_message:", extractedData.salon_location);
        }
        
        // Extract appointment details
        extractedData.old_date_time = hitlData.old_date_time || hitlData.cancelled_date_time || "";
        extractedData.new_date_time = hitlData.new_date_time || "";
        
        extractedData.hitl_message = parsed.hitl_message;
      } catch (e) {
        console.log("Could not parse hitl_message as JSON:", e.message);
        extractedData.hitl_message = parsed.hitl_message;
      }
    } else if (typeof parsed.hitl_message === 'object') {
      extractedData.customer_name = parsed.hitl_message.customer_name || extractedData.customer_name;
      extractedData.salon_location = parsed.hitl_message.salon_location || extractedData.salon_location;
      extractedData.old_date_time = parsed.hitl_message.old_date_time || parsed.hitl_message.cancelled_date_time || "";
      extractedData.new_date_time = parsed.hitl_message.new_date_time || "";
      extractedData.hitl_message = JSON.stringify(parsed.hitl_message);
      console.log("hitl_message extracted as object");
    }
  }
  
  // 6. Fallback: Extract customer name from user_message if not already extracted
  if (!extractedData.customer_name && extractedData.user_message) {
    console.log("Attempting to extract customer name from user_message");
    // Pattern: "My name is [Name]" or "Customer [Name] requests"
    const nameMatch = extractedData.user_message.match(/(?:my name is|customer\s+)([A-Za-z\s]+?)(?:\s+(?:wants?|request|booked|and|$))/i);
    if (nameMatch && nameMatch[1]) {
      extractedData.customer_name = nameMatch[1].trim();
      console.log("Customer name extracted from user_message:", extractedData.customer_name);
    }
  }
  
  // 7. Fallback: Extract salon location from generated_reply if not already extracted
  if (!extractedData.salon_location && extractedData.user_reply) {
    console.log("Attempting to extract salon location from user_reply");
    const locationMatch = extractedData.user_reply.match(/(Orchard Lucky Plaza|Bugis Duo Galleria)/);
    if (locationMatch) {
      extractedData.salon_location = locationMatch[1];
      console.log("Salon location extracted from user_reply:", extractedData.salon_location);
    }
  }
  
} catch (e) {
  console.log("JSON parsing error (safeguarded):", e.message);
  extractedData.user_reply = typeof rawText === 'string' ? rawText : JSON.stringify(rawText);
}

console.log("=== EXTRACTION COMPLETE ===");
console.log("Final extracted data:", extractedData);

return extractedData;
