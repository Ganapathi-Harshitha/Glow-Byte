// netlify/functions/chat.js
const fetch = require('node-fetch');

exports.handler = async function(event) {
  if (event.httpMethod !== 'POST') return { statusCode: 405, body: 'Method not allowed' };
  const body = JSON.parse(event.body || '{}');
  const messages = body.messages || [];
  if (!Array.isArray(messages) || messages.length === 0) return { statusCode: 400, body: JSON.stringify({error:'No messages'}) };

  const OPENAI_KEY = process.env.OPENAI_API_KEY;
  if (!OPENAI_KEY) return { statusCode: 500, body: JSON.stringify({error:'OpenAI key not configured'}) };

  const system = { role: 'system', content: 'You are Glow Byte assistant...' };
  const payload = { model:'gpt-4o-mini', messages: [system, ...messages], max_tokens:512, temperature:0.7 };

  try {
    const r = await fetch('https://api.openai.com/v1/chat/completions', {
      method:'POST',
      headers:{ 'Content-Type':'application/json', 'Authorization': `Bearer ${OPENAI_KEY}` },
      body: JSON.stringify(payload)
    });
    const data = await r.json();
    const reply = data.choices?.[0]?.message?.content ?? 'No reply';
    return { statusCode: 200, body: JSON.stringify({ reply }) };
  } catch (err) {
    return { statusCode: 500, body: JSON.stringify({ error: err.message }) };
  }
};
