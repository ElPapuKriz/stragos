document.addEventListener("DOMContentLoaded", function () {
    const chatButton = document.getElementById("chat-button");
    const chatWindow = document.getElementById("chat-window");
    const chatClose = document.getElementById("chat-close");
    const chatSend = document.getElementById("chat-send");
    const chatInput = document.getElementById("chat-input");
    const chatMessages = document.getElementById("chat-messages");
    const actionButtons = document.querySelectorAll(".chat-actions .action-btn");

    // Abrir / cerrar ventana
    chatButton.addEventListener("click", function () {
        chatWindow.style.display = "block";
        chatWindow.setAttribute("aria-hidden", "false");
        chatInput.focus();
    });

    chatClose.addEventListener("click", function () {
        chatWindow.style.display = "none";
        chatWindow.setAttribute("aria-hidden", "true");
    });

    // Enviar con botón
    chatSend.addEventListener("click", sendMessageFromInput);

    // Enviar con Enter
    chatInput.addEventListener("keydown", function (e) {
        if (e.key === "Enter") {
            e.preventDefault();
            sendMessageFromInput();
        }
    });

    // Acciones rápidas
    actionButtons.forEach(btn => {
        btn.addEventListener("click", function () {
            const action = btn.dataset.action;
            if (action === "ubicacion") {
                addMessage("Nuestra dirección: Av. Ejemplo 123 - Lima", "bot");
            } else if (action === "pedir") {
                addMessage("Visita nuestro catálogo en /paginas/catalogo.php para hacer tu pedido.", "bot");
            } else if (action === "horarios") {
                addMessage("Horario: Lun-Dom 10:00 - 23:00", "bot");
            }
        });
    });

    function sendMessageFromInput() {
        const text = chatInput.value.trim();
        if (!text) return;
        addMessage(text, "user");
        chatInput.value = "";
        // respuesta simulada
        setTimeout(() => {
            addMessage("Gracias, recibí tu mensaje: \"" + text + "\". En breve te respondo.", "bot");
        }, 500);
    }

    function addMessage(text, sender) {
        const msg = document.createElement("div");
        msg.classList.add("message");
        msg.classList.add(sender); // "user" o "bot"

        // Diferenciar diseño si quieres (burbuja y emisor)
        const bubble = document.createElement("div");
        bubble.classList.add("bubble");
        bubble.textContent = text;

        msg.appendChild(bubble);
        chatMessages.appendChild(msg);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
});
