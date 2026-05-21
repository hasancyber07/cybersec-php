function lookupIP() {
    let ip = prompt("Enter IP:");

    fetch("ip_lookup.php?ip=" + ip)
    .then(res => res.json())
    .then(data => {

        document.getElementById("result").innerHTML =
            "IP: " + data.query + "<br>" +
            "Country: " + data.country + "<br>" +
            "City: " + data.city + "<br>" +
            "<img src='https://flagsapi.com/" + data.countryCode + "/flat/64.png'><br>" +
            "<a href='https://www.google.com/maps?q=" + data.lat + "," + data.lon + "' target='_blank'>View Map</a>";
    });
}

function passwordCheck() {
    let pass = prompt("Enter password:");

    let strength = "Weak";

    if (pass.length >= 8) strength = "Medium";
    if (pass.length >= 12) strength = "Strong";

    alert(strength);
}
function generateHash() {
    let text = document.getElementById("hashInput").value;

    fetch("hash.php?text=" + text)
    .then(res => res.text())
    .then(data => {
        document.getElementById("hashResult").innerText = data;
    });
}
function loadLogs() {
    fetch("read_logs.php")
    .then(res => res.json())
    .then(data => {
        let list = document.getElementById("logs");
        list.innerHTML = "";

        data.forEach(log => {
            let li = document.createElement("li");
            li.textContent = log;
            list.appendChild(li);
        });
    });
}
document.getElementById("terminalInput").addEventListener("keypress", function(e) {

    if (e.key === "Enter") {

        let cmd = this.value;
        let output = document.getElementById("terminalOutput");

        output.innerHTML += "<div>> " + cmd + "</div>";

        handleCommand(cmd);

        this.value = "";
    }
});

function handleCommand(cmd) {

    let output = document.getElementById("terminalOutput");

    let parts = cmd.split(" ");

    if (cmd === "clear") {
        output.innerHTML = "";
    }

    else if (parts[0] === "ip") {

        fetch("ip_lookup.php?ip=" + parts[1])
        .then(res => res.json())
        .then(data => {
            output.innerHTML += `
                <div>
                ${data.query} - ${data.country} - ${data.city}
                </div>
            `;
        });
    }

    else {
        output.innerHTML += "<div>Unknown command</div>";
    }
}