class TrainModule {
    constructor() {
        this.initializeEventListeners();
        this.initializeModal();
    }

    initializeEventListeners() {
        const searchButton = document.getElementById('searchTrains');
        if (searchButton) {
            searchButton.addEventListener('click', () => this.searchTrains());
        }
    }

    initializeModal() {
        const modal = document.getElementById('confirmationModal');
        const closeBtn = modal.querySelector('.close');
        const confirmBtn = document.getElementById('confirmBooking');
        const cancelBtn = document.getElementById('cancelBooking');

        // Close modal when clicking the X
        closeBtn.onclick = () => {
            modal.style.display = 'none';
        };

        // Close modal when clicking outside
        window.onclick = (event) => {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        };

        // Handle confirmation
        confirmBtn.onclick = () => {
            this.handleBookingConfirmation();
        };

        // Handle cancellation
        cancelBtn.onclick = () => {
            modal.style.display = 'none';
        };
    }

    async searchTrains() {
        const source = document.getElementById('source').value.trim();
        const destination = document.getElementById('destination').value.trim();
        const resultsDiv = document.getElementById('trainResults');

        if (!source || !destination) {
            alert('Please enter both source and destination');
            return;
        }

        try {
            // Show loading state
            resultsDiv.innerHTML = '<div class="loading">Searching for trains...</div>';

            const response = await fetch('includes/search_trains.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ source, destination })
            });

            const data = await response.json();

            if (!data.success) {
                throw new Error(data.message || 'Failed to search trains');
            }

            if (data.trains.length === 0) {
                resultsDiv.innerHTML = '<div class="no-trains">No trains found for this route</div>';
                return;
            }

            // Generate HTML for train results
            const trainsHtml = this.generateTrainsHtml(data.trains);
            resultsDiv.innerHTML = trainsHtml;

        } catch (error) {
            console.error('Error searching trains:', error);
            resultsDiv.innerHTML = `<div class="error">Error: ${error.message}</div>`;
        }
    }

    generateTrainsHtml(trains) {
        return `
            <div class="trains-container">
                <h3>Available Trains</h3>
                <div class="trains-list">
                    ${trains.map(train => `
                        <div class="train-card">
                            <div class="train-header">
                                <h4>${train.train_name}</h4>
                                <span class="train-number">#${train.train_number}</span>
                            </div>
                            <div class="train-details">
                                <div class="route">
                                    <div class="station">
                                        <span class="time">${train.departure_time}</span>
                                        <span class="city">${train.source}</span>
                                    </div>
                                    <div class="journey-line">
                                        <i class="fas fa-arrow-right"></i>
                                    </div>
                                    <div class="station">
                                        <span class="time">${train.arrival_time}</span>
                                        <span class="city">${train.destination}</span>
                                    </div>
                                </div>
                                <div class="seats">
                                    <i class="fas fa-chair"></i>
                                    <span>${train.available_seats} seats available</span>
                                </div>
                            </div>
                            <button class="book-btn" onclick="trainModule.showConfirmation(${JSON.stringify(train).replace(/"/g, '&quot;')})">
                                Book Now
                            </button>
                        </div>
                    `).join('')}
                </div>
            </div>
        `;
    }

    showConfirmation(train) {
        const modal = document.getElementById('confirmationModal');
        
        // Display train details in confirmation modal
        document.getElementById('confirmTrainName').textContent = train.train_name;
        document.getElementById('confirmTrainNumber').textContent = `Train #${train.train_number}`;
        document.getElementById('confirmSource').textContent = train.source;
        document.getElementById('confirmDeparture').textContent = train.departure_time;
        document.getElementById('confirmDestination').textContent = train.destination;
        document.getElementById('confirmArrival').textContent = train.arrival_time;

        // Store train data for confirmation
        this.selectedTrain = train;

        // Show the modal
        modal.style.display = 'block';
    }

    async handleBookingConfirmation() {
        try {
            // Check if user is logged in
            const response = await fetch('includes/check_login.php');
            const data = await response.json();
            
            if (!data.logged_in) {
                // Show login modal if user is not logged in
                const loginModal = document.getElementById('loginModal');
                if (loginModal) {
                    loginModal.style.display = 'block';
                }
                return;
            }

            // Here you would typically send the booking data to your server
            console.log('Booking confirmed for train:', this.selectedTrain);
            
            // Show success message
            alert('Booking confirmed successfully!');
            
            // Close the modal
            document.getElementById('confirmationModal').style.display = 'none';
            
            // Clear selected train
            this.selectedTrain = null;
            
        } catch (error) {
            console.error('Error confirming booking:', error);
            alert('Error confirming booking. Please try again.');
        }
    }
}

// Initialize the module when the DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.trainModule = new TrainModule();
}); 