// First, ensure WeatherModule is available
if (typeof WeatherModule === 'undefined') {
    console.error('WeatherModule is not available. Make sure weatherModule.js is loaded before smartpacking.js');
}

// Define the module in the global scope
var SmartPackingModule = (function() {
    'use strict';

    class SmartPackingModule {
        constructor() {
            console.log('Initializing SmartPackingModule...');
            this.currentZone = '';
            if (typeof WeatherModule === 'undefined') {
                throw new Error('WeatherModule is required but not available');
            }
            this.weatherModule = new WeatherModule();
            console.log('SmartPackingModule initialized successfully');
        }

        // Function to map weather module zones to database zones
        mapZoneToDatabase(weatherZone) {
            const zoneMapping = {
                'HOT': 'Hot',
                'WARM': 'Moderate',
                'MILD': 'Moderate',
                'COOL': 'Moderate',
                'COLD': 'Cold',
                'FREEZING': 'Cold',
                'RAINY': 'Rainy'
            };
            return zoneMapping[weatherZone] || 'Moderate';
        }

        // Function to get packing list data
        async getPackingListData(zone) {
            console.log('Fetching packing list for zone:', zone);
            try {
                // Map the zone to database format
                const dbZone = this.mapZoneToDatabase(zone);
                console.log('Mapped zone for database:', dbZone);

                const response = await fetch('includes/packing_list.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=getPackingList&zone=${encodeURIComponent(dbZone)}`
                });

                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.error || `HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                console.log('Packing list data received:', data);

                if (data.error) {
                    throw new Error(data.error);
                }

                return data;
            } catch (error) {
                console.error('Error fetching packing list:', error);
                throw new Error(`Failed to fetch packing list: ${error.message}`);
            }
        }

        // Function to generate packing list display HTML
        generatePackingListDisplay(packingData) {
            console.log('Generating packing list display for:', packingData);
            let html = '<div class="packing-details">';

            // Add common items if they exist
            if (packingData['Common Items']) {
                html += `
                    <div class="packing-section">
                        <h3><i class="fa-solid fa-check-circle"></i> Common Items</h3>
                        <ul>
                            ${packingData['Common Items'].map(item => 
                                `<li><i class="fa-solid fa-check"></i> <strong>${item.item}</strong> - ${item.description}</li>`
                            ).join('')}
                        </ul>
                    </div>
                `;
            }

            // Add other categories
            Object.entries(packingData).forEach(([category, items]) => {
                if (category !== 'Common Items') {
                    html += `
                        <div class="packing-section">
                            <h3><i class="fa-solid fa-check-circle"></i> ${category}</h3>
                            <ul>
                                ${items.map(item => 
                                    `<li><i class="fa-solid fa-check"></i> <strong>${item.item}</strong> - ${item.description}</li>`
                                ).join('')}
                            </ul>
                        </div>
                    `;
                }
            });

            html += '</div>';
            return html;
        }

        // Function to generate error display HTML
        generateErrorDisplay(errorMessage) {
            console.error('Generating error display:', errorMessage);
            return `
                <div class="packing-details">
                    <div class="packing-section error">
                        <h3><i class="fa-solid fa-exclamation-circle"></i> Error</h3>
                        <p>${errorMessage || 'An error occurred while generating the packing list'}</p>
                    </div>
                </div>
            `;
        }

        // Main function to get weather zone and generate packing list
        async getSmartPackingList(city, date) {
            console.log('Getting smart packing list for:', { city, date });
            try {
                // Get weather data first
                const weatherData = await this.weatherModule.getWeatherZone(city, date);
                this.currentZone = weatherData.currentZone;

                // Get packing list data
                const packingData = await this.getPackingListData(this.currentZone);

                return {
                    weatherData,
                    packingData
                };
            } catch (error) {
                console.error('Error in smart packing process:', error);
                throw error;
            }
        }
    }

    // Make the module available globally
    window.SmartPackingModule = SmartPackingModule;
    return SmartPackingModule;
})();

// Initialize the module when the DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing smart packing functionality...');

    try {
        // Get all required DOM elements
        const elements = {
            getPackingListBtn: document.getElementById('getPackingList'),
            weatherZoneDiv: document.getElementById('weatherZone'),
            packingListDiv: document.getElementById('packingList'),
            cityInput: document.getElementById('city'),
            dateInput: document.getElementById('customDate')
        };

        console.log('Checking DOM elements:', elements);

        // Check if all required elements exist
        const missingElements = Object.entries(elements)
            .filter(([key, element]) => !element)
            .map(([key]) => key);

        if (missingElements.length > 0) {
            console.error('Required elements not found in the DOM:', missingElements);
            return;
        }

        console.log('All required elements found in the DOM');

        // Initialize smart packing module
        const smartPackingModule = new SmartPackingModule();
        console.log('SmartPackingModule instance created');

        // Function to update button state
        function updateButtonState(button, isLoading) {
            if (!button) {
                console.error('Button element is null');
                return;
            }
            button.disabled = isLoading;
            button.innerHTML = isLoading ? 
                '<i class="fas fa-spinner fa-spin"></i> Loading...' : 
                'Get Weather Zone';
            console.log('Button state updated:', { isLoading });
        }

        // Add click event listener to the main button
        elements.getPackingListBtn.addEventListener('click', async function() {
            console.log('Get Weather Zone button clicked');
            const city = elements.cityInput.value.trim();
            const date = elements.dateInput.value;

            console.log('Input values:', { city, date });

            if (!city) {
                alert('Please enter a city name');
                return;
            }

            if (!date) {
                alert('Please select a date');
                return;
            }

            // Store reference to the button
            const button = this;

            // Update button state to loading
            updateButtonState(button, true);

            try {
                console.log('Fetching smart packing list...');
                const result = await smartPackingModule.getSmartPackingList(city, date);
                console.log('Smart packing list received:', result);
                
                // Display only zone box and generate button
                elements.weatherZoneDiv.innerHTML = `
                    <div class="zone-box ${result.weatherData.currentZone.toLowerCase()}">
                        <i class="fa-solid fa-temperature-high"></i>
                        ${result.weatherData.currentZone}
                    </div>
                    <button type="button" id="generateList" class="generate-list-btn">Generate Packing List</button>
                `;
                elements.weatherZoneDiv.classList.remove('hidden');
                console.log('Weather zone displayed');

                // Add event listener to the generate list button
                const generateListBtn = document.getElementById('generateList');
                if (generateListBtn) {
                    console.log('Adding click handler to Generate Packing List button');
                    generateListBtn.addEventListener('click', function() {
                        console.log('Generate Packing List button clicked');
                        elements.packingListDiv.innerHTML = smartPackingModule.generatePackingListDisplay(result.packingData);
                        elements.packingListDiv.classList.remove('hidden');
                        console.log('Packing list displayed');
                    });
                } else {
                    console.error('Generate List button not found');
                }
            } catch (error) {
                console.error('Error in main process:', error);
                elements.weatherZoneDiv.innerHTML = smartPackingModule.weatherModule.generateErrorDisplay(error.message);
                elements.weatherZoneDiv.classList.remove('hidden');
            } finally {
                // Reset button state using the stored reference
                updateButtonState(button, false);
            }
        });

        console.log('Smart packing functionality initialized successfully');
    } catch (error) {
        console.error('Error initializing smart packing functionality:', error);
    }
}); 