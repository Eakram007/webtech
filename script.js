function pressButton(value) {
    var display = document.getElementById("display");
    display.value += value;
}

function clearScreen() {
    var display = document.getElementById("display");
    display.value = "";
}

function getResult() {
    var display = document.getElementById("display");
    display.value = eval(display.value);
}
