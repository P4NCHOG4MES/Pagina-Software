// openai.js
const API_KEY = '';

async function sendMsgToOpenAI(prompt) {
    const res = await fetch('https://api.openai.com/v1/chat/completions', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + API_KEY
        },
        body: JSON.stringify({
            model: 'gpt-3.5-turbo',
            messages: [
                { "role": "user", "content": prompt }
            ]
        }),
    });

    return await res.json();
}

export { sendMsgToOpenAI };
