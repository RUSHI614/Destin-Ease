document.addEventListener('DOMContentLoaded', function() {
    const getWeatherBtn = document.getElementById('getWeather');
    const cityInput = document.getElementById('city');
    const dateInput = document.getElementById('customDate');
    const form = document.querySelector('.fromto');

    // Only proceed if we're on a page with weather functionality
    if (!getWeatherBtn || !cityInput || !dateInput || !form) {
        return; // Exit if any required elements are missing
    }

    // Function to determine weather zone and color/icon
    function getZoneInfo(temperature, weatherCondition) {
        const condition = weatherCondition.toLowerCase();
        
        // First check for rain conditions
        if (condition.includes('rain')) {
            return { label: "RAINY ZONE", class: "rainy", icon: "<i class='fa-solid fa-cloud-rain'></i>" };
        }
        
        // Then check temperature-based zones
        if (temperature >= 30) {
            return { label: "HOT ZONE", class: "hot", icon: "<i class='fa-solid fa-sun'></i>" };
        } else if (temperature >= 25) {
            return { label: "WARM ZONE", class: "warm", icon: "<i class='fa-solid fa-temperature-three-quarters'></i>" };
        } else if (temperature >= 20) {
            return { label: "MILD ZONE", class: "mild", icon: "<i class='fa-solid fa-cloud-sun'></i>" };
        } else if (temperature >= 15) {
            return { label: "COOL ZONE", class: "cool", icon: "<i class='fa-solid fa-wind'></i>" };
        } else if (temperature >= 10) {
            return { label: "COLD ZONE", class: "cold", icon: "<i class='fa-solid fa-snowflake'></i>" };
        } else {
            return { label: "FREEZING ZONE", class: "freezing", icon: "<i class='fa-solid fa-icicles'></i>" };
        }
    }

    getWeatherBtn.addEventListener('click', async function() {
        const city = cityInput.value.trim();
        const date = dateInput.value;

        // Remove any previous output
        const prevOutput = document.querySelector('.weather-info');
        if (prevOutput) prevOutput.remove();

        if (!city) {
            alert('Please enter a city name');
            return;
        }

        if (!date) {
            alert('Please select a date');
            return;
        }

        try {
            // Show loading state
            getWeatherBtn.disabled = true;
            getWeatherBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';

            // Get weather data through our PHP backend
            const response = await fetch('includes/weather.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `city=${encodeURIComponent(city)}&date=${encodeURIComponent(date)}`
            });

            if (!response.ok) {
                const errorData = await response.json();
                throw new Error(errorData.error || `HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            
            if (data.error) {
                throw new Error(data.error);
            }

            const zoneInfo = getZoneInfo(data.temperature, data.weather_condition);

            // Create output HTML
            const outputHTML = `
                <div class="weather-info">
                    <div class="weather-card">
                        <h2>${city}</h2>
                        <div class="zone-box ${zoneInfo.class}">
                            ${zoneInfo.icon} ${zoneInfo.label}
                            <span style='margin-left:10px;'>(${Math.round(data.temperature)}°C)</span>
                        </div>
                        <div class="zone-details">
                            <div class="zone-detail-item">
                                <i class="fa-solid fa-temperature-high"></i>
                                <span>Temperature:</span> <span>${Math.round(data.temperature)}</span>°C
                            </div>
                            <div class="zone-detail-item">
                                <i class="fa-solid fa-droplet"></i>
                                <span>Humidity:</span> <span>${data.humidity}</span>%
                            </div>
                            <div class="zone-detail-item">
                                <i class="fa-solid fa-wind"></i>
                                <span>Wind Speed:</span> <span>${data.wind}</span> m/s
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Add new output
            form.insertAdjacentHTML('afterend', outputHTML);

        } catch (error) {
            console.error('Error:', error);
            // Show error in a styled alert
            const errorDiv = document.createElement('div');
            errorDiv.className = 'weather-info';
            errorDiv.innerHTML = `
                <div class="weather-card">
                    <div class="zone-box error">
                        <i class="fa-solid fa-exclamation-circle"></i>
                        Error: ${error.message}
                    </div>
                </div>
            `;
            form.insertAdjacentHTML('afterend', errorDiv.outerHTML);
        } finally {
            // Reset button state
            getWeatherBtn.disabled = false;
            getWeatherBtn.textContent = 'Get Weather';
        }
    });
});