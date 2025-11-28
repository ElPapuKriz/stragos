/* ===== Chat JS avanzado (acciones + contexto) ===== */
(() => {
  const API_ENDPOINT = "/api/proxy_gemini.php"; // <<-- ajusta ruta a tu proxy server (ver más abajo)
  const chatButton = document.getElementById("chat-button");
  const chatWindow = document.getElementById("chat-window");
  const chatClose = document.getElementById("chat-close");
  const chatMessages = document.getElementById("chat-messages");
  const chatInput = document.getElementById("chat-input");
  const chatSend = document.getElementById("chat-send");
  const actionButtons = document.querySelectorAll(".action-btn");

  let waiting = false;

  function openChat(){ chatWindow.style.display = "flex"; chatWindow.setAttribute('aria-hidden','false'); chatInput.focus(); }
  function closeChat(){ chatWindow.style.display = "none"; chatWindow.setAttribute('aria-hidden','true'); chatButton.focus(); }

  chatButton.addEventListener("click", ()=> {
    if(chatWindow.style.display === "flex") closeChat(); else openChat();
  });
  chatClose.addEventListener("click", closeChat);
  document.addEventListener("keydown",(e)=>{ if(e.key==='Escape') closeChat(); });

  function appendMessage(text, who='bot'){
    const div = document.createElement('div');
    div.className = (who==='user' ? 'user-message' : 'bot-message');
    div.textContent = text;
    chatMessages.appendChild(div);
    chatMessages.scrollTop = chatMessages.scrollHeight;
    return div;
  }

  // Extrae contexto de la página: título, meta description, teléfonos, emails, direcciones, horarios y secciones de interés
  function getSiteContext(){
    try {
      const title = document.title || '';
      const metaDesc = document.querySelector('meta[name="description"]')?.content || '';
      const bodyText = document.body.innerText || '';
      // phones (básico, admite +51, números con espacios o guiones)
      const phones = Array.from(new Set((bodyText.match(/(\+?\d{2,3}\s?-?\d{3,4}\s?-?\d{3,4})|\+?\d{9,12}/g) || []))).slice(0,6);
      const emails = Array.from(new Set(bodyText.match(/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-z]{2,}/g) || [])).slice(0,6);

      // Buscar horarios: busca el texto cercano a "Horarios" o "Horario"
      let horarios = [];
      const headings = [...document.querySelectorAll('h1,h2,h3,h4,h5,strong')];
      const hHor = headings.find(h => /horar/i.test(h.textContent));
      if(hHor){
        // recolectar los <p> posteriores dentro del mismo contenedor (limitado)
        let el = hHor.parentElement;
        horarios = [...el.querySelectorAll('p')].map(p => p.innerText.trim()).filter(t=>t).slice(0,10);
      } else {
        // fallback: busca líneas que incluyan "am" o "pm"
        horarios = (bodyText.split('\n').filter(l => /am|pm|AM|PM/.test(l)).map(l=>l.trim())).slice(0,6);
      }

      // buscar direcciones (heurística: buscar "Av." o "C/" o palabras "Av" "Avenida")
      let direcciones = [];
      const addrMatches = bodyText.match(/(Av\.?|Avenida|Calle|Jr\.?|Jr|Altura|Sector|Urbanización)[^\n]{0,80}/gi) || [];
      if(addrMatches.length) direcciones = Array.from(new Set(addrMatches)).slice(0,6);

      // extraer secciones de interés: nombres de secciones como "LOS MAS VENDIDOS", "PROMOCIONES", etc.
      const sections = [...document.querySelectorAll('.vendido, .promociones, header, footer')]
                      .map(el => el.textContent.trim().replace(/\s+/g,' ').slice(0,250))
                      .filter(t=>t).slice(0,6);

      // resumen conciso para enviar al asistente
      const ctxParts = [
        `titulo: ${title}`,
        metaDesc ? `descripcion: ${metaDesc}` : '',
        phones.length ? `telefonos: ${phones.join(' | ')}` : '',
        emails.length ? `emails: ${emails.join(' | ')}` : '',
        direcciones.length ? `direcciones: ${direcciones.join(' | ')}` : '',
        horarios.length ? `horarios: ${horarios.join(' | ')}` : '',
        sections.length ? `secciones: ${sections.join(' || ')}` : ''
      ].filter(Boolean);

      return ctxParts.join('\n');
    } catch(e){
      return '';
    }
  }

  // Enviar al proxy server (recomendado)
  async function sendToServer(message, extraHint=''){
    if(waiting) return;
    waiting = true;
    chatInput.disabled = true;
    chatSend.disabled = true;
    actionButtons.forEach(b=>b.disabled=true);

    // añadir mensaje del usuario
    appendMessage(message,'user');
    // placeholder "escribiendo"
    const placeholder = appendMessage('Escribiendo…','bot');

    const payload = {
      message,
      context: getSiteContext(),
      hint: extraHint // opción para pasar una instrucción especial al proxy si quieres
    };

    try {
      const res = await fetch(API_ENDPOINT, {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify(payload)
      });
      const data = await res.json();
      const reply = data.reply || 'Lo siento, no obtuve respuesta.';
      placeholder.textContent = reply;
      chatMessages.scrollTop = chatMessages.scrollHeight;
    } catch(err){
      placeholder.textContent = 'Error conectando con el servidor.';
      console.error(err);
    } finally {
      waiting = false;
      chatInput.disabled = false;
      chatSend.disabled = false;
      actionButtons.forEach(b=>b.disabled=false);
      chatInput.focus();
    }
  }

  // manejar envío por formulario / Enter
  function handleSend(){
    const txt = chatInput.value.trim();
    if(!txt) return;
    chatInput.value = '';
    sendToServer(txt);
  }

  chatSend.addEventListener('click', handleSend);
  chatInput.addEventListener('keypress', (e)=>{ if(e.key==='Enter') handleSend(); });

  // mapear acciones rápidas
  function handleAction(action){
    switch(action){
      case 'ubicacion':
        // pedimos al modelo que extraiga direcciones encontradas en el contexto
        sendToServer('¿Cuáles son las direcciones de las tiendas y cómo llegar?', 'EXTRACT_ADDRESSES');
        break;
      case 'horarios':
        sendToServer('¿Cuáles son los horarios de atención?','EXTRACT_HORARIOS');
        break;
      case 'pedir':
        // ofreces opciones: enviar mensaje que inicie el proceso de pedido
        sendToServer('Quiero realizar un pedido. ¿Cómo puedo hacerlo y qué datos necesitas?','ORDER_INTENT');
        break;
      
      default:
        sendToServer('Hola');
    }
  }

  actionButtons.forEach(btn => {
    btn.addEventListener('click', ()=>{ handleAction(btn.dataset.action); });
  });

  // inicio: si quieres autoabrir en pruebas, descomenta:
  // openChat();

})();
