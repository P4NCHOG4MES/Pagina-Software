import React, { useState, useEffect } from 'react';
import './App.css'; // Importa tus estilos CSS


import gptLogo from './assets/logo2.png';
import addBtn from './assets/add-30.png';
import msgIcon from './assets/message.svg';
import home from './assets/home.svg';
import saved from './assets/bookmark.svg';
import rocket from './assets/rocket.svg';
import sendBtn from './assets/send.svg';
import userIcon from './assets/user-icon.png';
import gptImgLogo from './assets/logo2.png';
import { sendMsgToOpenAI } from './openai';
// ... (importaciones y componentes anteriores)


function App() {
  const [input, setInput] = useState("");
  const [chats, setChats] = useState([]);

  useEffect(() => {
    const chatDiv = document.getElementById('chatDiv');
    chatDiv.scrollTop = chatDiv.scrollHeight;
  }, [chats]);

  const handleSend = async () => {
    if (input.trim() === '') return;
  
    const userChat = {
      role: 'user',
      content: input,
    };
  
    const newChats = [...chats, userChat];
    setChats(newChats);
    setInput('');
  
    const response = await sendMsgToOpenAI(input);
  console.log('OpenAI response:', response);

  if (
    response.choices &&
    response.choices.length > 0 &&
    response.choices[0].message &&
    response.choices[0].message.content &&
    response.choices[0].message.role === 'assistant'
  ) {
    const botChat = {
      role: 'bot',
      content: response.choices[0].message.content,
    };

    console.log('Bot chat:', botChat);

    const updatedChats = [...newChats, botChat];
    setChats(updatedChats);

    console.log('Updated chats:', updatedChats);
  } else {
    console.error('La respuesta de la API no tiene el formato esperado:', response);
  }
};






  return (
    <div className="App">
      <div className="sideBar">
        <div className="upperSide">
          <div className="upperSideTop">
            <img src={gptLogo} alt="Logo" className="logo" />
            <span className="brand">MedicAI</span>
          </div>
          <button className="midBtn">
            <img src={addBtn} alt="new chat" className="addBtn" />Nueva conversacion
          </button>
          <div className="upperSideBottom">
            <button className="query">
              <img src={msgIcon} alt="Query" />Que es un asistente medico de IA?
            </button>
            <button className="query">
              <img src={msgIcon} alt="Query" />Como puede ayudar?
            </button>
          </div>
        </div>
        <div className="lowerSide">
          <div className="listItems">
            <img src={home} alt="" className="listItemsImg"></img>Inicio
          </div>
          <div className="listItems">
            <img src={saved} alt="" className="listItemsImg"></img>Guardado
          </div>
          <div className="listItems">
            <img src={rocket} alt="" className="listItemsImg"></img>Actualizar
          </div>
        </div>
      </div>


      <div className="main">
        <div className="chats" id="chatDiv">
          {chats.map((chat, index) => (
            <div key={index} className={`chat ${chat.role}`}>
              {chat.role === 'user' && (
                <img className='chatImg' src={userIcon} alt="User" />
              )}
              {chat.role === 'bot' && (
                <img className='chatImg' src={gptImgLogo} alt="Bot" />
              )}
              <p className="txt">{chat.content}</p>
            </div>
          ))}
        </div>

        <div className="chatFooter">
          <div className="inp">
            <input
              type="text"
              placeholder='Escribe una petición'
              value={input}
              onChange={(e) => setInput(e.target.value)}
            />
            <button className="send" onClick={handleSend}>
              <img src={sendBtn} alt="send" />
            </button>
          </div>
          <p>MedicAI puede producir errores sobre algunos temas</p>
        </div>
      </div>
    </div>
  );
}

export default App;
