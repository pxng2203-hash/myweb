document.addEventListener("DOMContentLoaded", () => {
    const container = document.querySelector(".container");
    container.style.opacity = "0";
    container.style.transform = "translateY(30px)";
    
    setTimeout(() => {
        container.style.transition = "1s";
        container.style.opacity = "1";
        container.style.transform = "translateY(0)";
    }, 100);
});

const buttons = document.querySelectorAll("button, a.btn");
buttons.forEach(btn => {
    btn.addEventListener("mouseover", () => {
        btn.style.transform = "scale(1.05)";
    });
    btn.addEventListener("mouseout", () => {
        btn.style.transform = "scale(1)";
    });
});

function typePlaceholder(inputElement, text) {
    let i = 0;
    function typing() {
        if (i < text.length) {
            inputElement.setAttribute("placeholder", text.substring(0, i + 1));
            i++;
            setTimeout(typing, 80);
        }
    }
    typing();
}

const usernameInput = document.getElementById("username");
const passwordInput = document.getElementById("password");

typePlaceholder(usernameInput, "กรอกชื่อผู้ใช้ของคุณ...");
setTimeout(() => {
    typePlaceholder(passwordInput, "กรอกรหัสผ่านของคุณ...");
}, 600); 

typePlaceholder();

const steam = document.createElement("div");
steam.style.position = "fixed";
steam.style.top = "50%";
steam.style.left = "50%";
steam.style.width = "120px";
steam.style.height = "120px";
steam.style.background = "radial-gradient(white, transparent)";
steam.style.opacity = "0.08";
steam.style.filter = "blur(45px)";
steam.style.borderRadius = "50%";
steam.style.animation = "steamMove 6s infinite ease-in-out";
steam.style.zIndex = "-1";
document.body.appendChild(steam);
