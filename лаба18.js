// ------------------------
// ЗАДАНИЕ 1 — Получение данных формы
// ------------------------

document.getElementById("formBtn").addEventListener("click", () => {
    const name = document.getElementById("nameField").value;
    const age = document.getElementById("ageField").value;
    const agree = document.getElementById("agreeCheck").checked;

    const gender = document.querySelector("input[name='gender']:checked");
    const genderValue = gender ? gender.value : "Не выбрано";

    const city = document.getElementById("cityList").value;

    alert(
        `Имя: ${name}\nВозраст: ${age}\nСогласие: ${agree}\nПол: ${genderValue}\nГород: ${city}`
    );
});

// ------------------------
// ЗАДАНИЕ 2 — Валидация
// ------------------------

document.getElementById("validBtn").addEventListener("click", () => {
    const email = document.getElementById("emailHTML");
    const phone = document.getElementById("phoneJS").value;
    const pass = document.getElementById("passReg").value;
    let out = "";

    if (!email.checkValidity()) {
        out += "Email введён неверно.<br>";
    } else {
        out += "Email OK!<br>";
    }

    const phonePattern = /^\+7-\d{3}-\d{3}-\d{2}-\d{2}$/;

    if (phonePattern.test(phone)) {
        out += "Телефон OK!<br>";
    } else {
        out += "Телефон неверного формата!<br>";
    }

    const passPattern = /^(?=.*[A-Z])(?=.*\d).{6,}$/;

    if (passPattern.test(pass)) {
        out += "Пароль OK!<br>";
    } else {
        out += "Пароль должен быть минимум 6 символов, содержать 1 заглавную букву и 1 цифру!";
    }

    document.getElementById("validResult").innerHTML = out;
});

// ------------------------
// ЗАДАНИЕ 3 — RegExp
// ------------------------

document.getElementById("regTest").addEventListener("click", () => {
    const text = document.getElementById("textArea").value;
    let result = "";

    const regexp = /\b\w{5}\b/g;

    result += "<b>match(): </b>" + JSON.stringify(text.match(regexp)) + "<br>";
    result += "<b>search(): </b>" + text.search(regexp) + "<br>";
    result += "<b>replace(): </b>" + text.replace(regexp, "[слово]") + "<br>";
    result += "<b>split(): </b>" + JSON.stringify(text.split(" ")) + "<br>";

    result += "<b>test(): </b>" + regexp.test(text) + "<br>";

    const execRes = regexp.exec(text);
    result += "<b>exec(): </b>" + (execRes ? execRes[0] : "нет совпадений") + "<br>";

    document.getElementById("regOut").innerHTML = result;
});
