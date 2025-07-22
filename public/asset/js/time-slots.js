const TimeSlots = {
    container: null,
    selectedSummary: null,
    selectedText: null,

    init() {
        this.container = document.getElementById('time-slots-container');
        this.selectedSummary = document.getElementById('selectedSummary');
        this.selectedText = document.getElementById('selectedTimeText');
        
        if (!this.container) {
            console.error('Time slots container not found');
            return;
        }
    },

    load(date, duration) {
        if (!this.container) this.init();
        if (!this.container) return;

        this.container.innerHTML = '<p class="text-info">Loading available time slots...</p>';

        fetch(`/appointments/get-time-slots?date=${date}&duration=${duration}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    this.display(data.time_slots);
                } else {
                    this.showError(data.message);
                }
            })
            .catch(error => {
                console.error('Time slots error:', error);
                this.showError('Connection error: ' + error.message);
            });
    },

    display(slots) {
        if (!this.container || !slots || slots.length === 0) {
            this.showError('No available time slots for the selected date');
            return;
        }

        let html = '<div class="time-slots-grid">';
        slots.forEach(slot => {
            const isDisabled = slot.isBooked || slot.isPast;
            html += `
                <div class="time-slot ${isDisabled ? 'disabled' : ''}">
                    <button class="btn btn-outline-primary w-100 ${isDisabled ? 'disabled' : ''}" 
                            ${isDisabled ? 'disabled' : ''} 
                            onclick="TimeSlots.select('${slot.time}')">
                        ${slot.time}
                        ${slot.isBooked ? '<br><small>(Booked)</small>' : ''}
                        ${slot.isPast ? '<br><small>(Past)</small>' : ''}
                    </button>
                </div>
            `;
        });
        html += '</div>';
        
        this.container.innerHTML = html;
    },

    showError(message) {
        if (!this.container) return;
        this.container.innerHTML = `<p class="text-warning">⚠️ ${message || 'Failed to load time slots'}</p>`;
    },

    select(time) {
        if (!this.selectedSummary || !this.selectedText) return;
        
        this.selectedText.textContent = time;
        this.selectedSummary.style.display = 'block';

        // Update any form inputs
        const timeInput = document.querySelector('input[name="appointment_time"]');
        if (timeInput) timeInput.value = time;

        // Update UI to show selection
        document.querySelectorAll('.time-slot button').forEach(btn => {
            btn.classList.remove('active');
            if (btn.textContent.trim().startsWith(time)) {
                btn.classList.add('active');
            }
        });
    }
};

// Initialize when document is ready
document.addEventListener('DOMContentLoaded', () => TimeSlots.init());
