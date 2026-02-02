// Calendar functionality
let currentDate = new Date();

function renderCalendar() {
    const monthEl = document.getElementById('currentMonth');
    const datesEl = document.getElementById('calendarDates');
    
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    
    // Set month/year header
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
                       'July', 'August', 'September', 'October', 'November', 'December'];
    monthEl.textContent = `${monthNames[month]} ${year}`;
    
    // Get first day of month and number of days
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const today = new Date();
    
    // Clear previous dates
    datesEl.innerHTML = '';
    
    // Add empty cells for days before month starts
    for (let i = 0; i < firstDay; i++) {
        const emptyCell = document.createElement('div');
        emptyCell.className = 'calendar-date empty';
        datesEl.appendChild(emptyCell);
    }
    
    // Add dates
    for (let day = 1; day <= daysInMonth; day++) {
        const dateCell = document.createElement('div');
        dateCell.className = 'calendar-date';
        dateCell.textContent = day;
        
        // Highlight today
        if (day === today.getDate() && 
            month === today.getMonth() && 
            year === today.getFullYear()) {
            dateCell.classList.add('today');
        }
        
        datesEl.appendChild(dateCell);
    }
}

// Navigation
document.getElementById('prevMonth')?.addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() - 1);
    renderCalendar();
});

document.getElementById('nextMonth')?.addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() + 1);
    renderCalendar();
});

// Initialize calendar
if (document.getElementById('calendar')) {
    renderCalendar();
}

// File upload display handler
const fileInput = document.getElementById('fileInput');
const fileName = document.querySelector('.file-name');

if (fileInput) {
    fileInput.addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            fileName.textContent = '✓ ' + this.files[0].name;
        } else {
            fileName.textContent = '';
        }
    });
}
