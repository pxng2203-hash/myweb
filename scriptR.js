// ฟังก์ชันพิมพ์ placeholder ทีละตัว
function typePlaceholder(inputElement, text) {
    let i = 0;
    function typing() {
        if (i < text.length) {
            inputElement.setAttribute("placeholder", text.substring(0, i + 1));
            i++;
            setTimeout(typing, 60);
        }
    }
    typing();
}

// จับ input ทั้ง 4 ช่อง (มีทั้งหน้า Login และ Register)
const usernameInput = document.getElementById("username");
const passwordInput = document.getElementById("password");
const fullNameInput = document.getElementById("fullname");
const addressInput = document.getElementById("address");

// ตรวจว่าช่องไหนมีอยู่ในหน้านี้ → ค่อยเริ่มทำงาน
if (usernameInput) typePlaceholder(usernameInput, "กรอกชื่อผู้ใช้ของคุณ...");
if (passwordInput) setTimeout(() => typePlaceholder(passwordInput, "กรอกรหัสผ่านของคุณ..."), 500);
if (fullNameInput) setTimeout(() => typePlaceholder(fullNameInput, "กรอกชื่อ-นามสกุลของคุณ..."), 1000);
if (addressInput) setTimeout(() => typePlaceholder(addressInput, "กรอกที่อยู่ของคุณ..."), 1500);
