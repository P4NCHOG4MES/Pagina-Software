const API_KEY = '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'

async function getCompletion(prompt) {
    const res = await fetch('https://api.openai.com/v1/chat/completions', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'Authorization': 'Bearer ' + API_KEY
    },
    body: JSON.stringify({
        model: 'gpt-3.5-turbo',
        messages: [
            {"role": "user","content": prompt}
        ]

    }),
});

    return await res.json()
}

const prompt = document.querySelector('#user-input')
const button = document.querySelector('#send-button')
const output = document.querySelector('#output')

button.addEventListener('click', async () => {
    if (!prompt.value) return

    const response = await getCompletion(prompt.value)
    output.innerHTML = response.choices[0].message.content
})