// Yasmin Siqueira Lobo
async function getWeather() {
    const city = document.getElementById('cityInput').value.trim();
    const result = document.getElementById('weatherResult');
    if (!city) {
        result.textContent = 'Digite uma cidade.';
        return;
    }
    try {
        const response = await fetch('weather.php?city=' + encodeURIComponent(city));
        if (!response.ok) throw new Error();
        const data = await response.json();
        result.textContent = `Previsão do tempo para ${data.name}: ${data.description}. Temperatura atual: ${data.temp}°C`;
    } catch {
        result.textContent = 'Não foi possível consultar a cidade. Confira o nome e a configuração do servidor.';
    }
}
