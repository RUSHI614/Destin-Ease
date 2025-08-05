class WeatherModule {
    constructor() {
        this.currentZone = '';
    }

    // Function to determine weather zone and color/icon
    getZoneInfo(temperature, weatherCondition) {
        console.log('Determining zone for:', { temperature, weatherCondition });
        const condition = weatherCondition.toLowerCase();
        
        // First check for rain conditions
        if (condition.includes('rain')) {
            return { 
                label: "RAINY ZONE", 
                class: "rainy", 
                icon: "<i class='fa-solid fa-cloud-rain'></i>" 
            };
        }
        
        // Then check temperature-based zones
        if (temperature >= 30) {
            return { 
                label: "HOT ZONE", 
                class: "hot", 
                icon: "<i class='fa-solid fa-sun'></i>" 
            };
        } else if (temperature >= 25) {
            return { 
                label: "WARM ZONE", 
                class: "warm", 
                icon: "<i class='fa-solid fa-temperature-three-quarters'></i>" 
            };
        } else if (temperature >= 20) {
            return { 
                label: "MILD ZONE", 
                class: "mild", 
                icon: "<i class='fa-solid fa-cloud-sun'></i>" 
            };
        } else if (temperature >= 15) {
            return { 
                label: "COOL ZONE", 
                class: "cool", 
                icon: "<i class='fa-solid fa-wind'></i>" 
            };
        } else if (temperature >= 10) {
            return { 
                label: "COLD ZONE", 
                class: "cold", 
                icon: "<i class='fa-solid fa-snowflake'></i>" 
            };
        } else {
            return { 
                label: "FREEZING ZONE", 
                class: "freezing", 
                icon: "<i class='fa-solid fa-icicles'></i>" 
            };
        }
    }

    // Function to fetch weather data
    async getWeatherData(city, date) {
        console.log('Fetching weather data for:', { city, date });
        try {
            const response = await fetch('includes/weather.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `city=${encodeURIComponent(city)}&date=${encodeURIComponent(date)}`
            });

            console.log('Weather API Response Status:', response.status);
            
            if (!response.ok) {
                const errorData = await response.json();
                console.error('Weather API Error:', errorData);
                throw new Error(errorData.error || `Weather service error: ${response.status}`);
            }

            const weatherData = await response.json();
            console.log('Weather Data Received:', weatherData);
            
            if (weatherData.error) {
                console.error('Weather Data Error:', weatherData.error);
                throw new Error(weatherData.error);
            }

            if (!weatherData.temperature || !weatherData.weather_condition) {
                console.error('Invalid Weather Data:', weatherData);
                throw new Error('Invalid weather data received from server');
            }

            return weatherData;
        } catch (error) {
            console.error('Weather Fetch Error:', error);
            throw new Error(`Failed to fetch weather data: ${error.message}`);
        }
    }

    // Function to get weather zone
    async getWeatherZone(city, date) {
        console.log('Getting weather zone for:', { city, date });
        try {
            const weatherData = await this.getWeatherData(city, date);
            const zoneInfo = this.getZoneInfo(weatherData.temperature, weatherData.weather_condition);
            this.currentZone = zoneInfo.label.replace(' ZONE', ''); // Remove "ZONE" for database lookup

            console.log('Weather Zone Determined:', {
                temperature: weatherData.temperature,
                condition: weatherData.weather_condition,
                zone: this.currentZone
            });

            return {
                city: city,
                temperature: Math.round(weatherData.temperature),
                humidity: weatherData.humidity,
                wind: weatherData.wind,
                zoneInfo: zoneInfo,
                currentZone: this.currentZone
            };
        } catch (error) {
            console.error('Weather Zone Error:', error);
            throw error;
        }
    }

    // Function to generate weather display HTML
    generateWeatherDisplay(weatherData) {
        console.log('Generating weather display for:', weatherData);
        return `
            <div class="weather-info">
                <div class="weather-card">
                    <h2>${weatherData.city}</h2>
                    <div class="zone-box ${weatherData.zoneInfo.class}">
                        ${weatherData.zoneInfo.icon} ${weatherData.zoneInfo.label}
                        <span style='margin-left:10px;'>(${weatherData.temperature}°C)</span>
                    </div>
                    <div class="zone-details">
                        <div class="zone-detail-item">
                            <i class="fa-solid fa-temperature-high"></i>
                            <span>Temperature:</span> <span>${weatherData.temperature}</span>°C
                        </div>
                        <div class="zone-detail-item">
                            <i class="fa-solid fa-droplet"></i>
                            <span>Humidity:</span> <span>${weatherData.humidity}</span>%
                        </div>
                        <div class="zone-detail-item">
                            <i class="fa-solid fa-wind"></i>
                            <span>Wind Speed:</span> <span>${weatherData.wind}</span> m/s
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    // Function to generate error display HTML
    generateErrorDisplay(errorMessage) {
        console.error('Generating error display:', errorMessage);
        return `
            <div class="weather-info">
                <div class="weather-card">
                    <div class="zone-box error">
                        <i class="fa-solid fa-exclamation-circle"></i>
                        ${errorMessage || 'An error occurred while fetching the weather data'}
                    </div>
                </div>
            </div>
        `;
    }
}

// Export the module
window.WeatherModule = WeatherModule; 