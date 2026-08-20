// Visitor Management System JavaScript Logic (Frontend Only)

// Wait for DOM to load
document.addEventListener('DOMContentLoaded', () => {
    // DOM Elements
    const visitorForm = document.getElementById('visitorForm');
    const visitorTableBody = document.getElementById('visitorTableBody');
    const searchInput = document.getElementById('searchInput');
    const alertBox = document.getElementById('alertBox');

    // Load initial sample visitors if localStorage is empty
    initLocalStorage();

    // Initial render of visitors list
    renderVisitors();

    // Event Listener: Form Submit (Register Visitor)
    visitorForm.addEventListener('submit', (e) => {
        e.preventDefault();

        // Get Form Values
        const name = document.getElementById('name').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const personToVisit = document.getElementById('personToVisit').value.trim();
        const purpose = document.getElementById('purpose').value.trim();

        if (!name || !phone || !personToVisit || !purpose) {
            showAlert('Please fill in all required fields.', 'danger');
            return;
        }

        // Create New Visitor Object
        const newVisitor = {
            id: generateId(),
            name: name,
            phone: phone,
            personToVisit: personToVisit,
            purpose: purpose,
            checkIn: new Date().toLocaleString(),
            checkOut: null,
            status: 'Inside'
        };

        // Save to localStorage
        const visitors = getVisitors();
        visitors.unshift(newVisitor); // Add new visitor at the top
        saveVisitors(visitors);

        // Reset form & display notification
        visitorForm.reset();
        showAlert(`Visitor "${name}" registered successfully!`, 'success');

        // Refresh Table
        renderVisitors(searchInput.value);
    });

    // Event Listener: Real-time Search Input
    searchInput.addEventListener('input', () => {
        renderVisitors(searchInput.value.trim());
    });

    // Function: Get visitors array from localStorage
    function getVisitors() {
        const data = localStorage.getItem('visitors');
        return data ? JSON.parse(data) : [];
    }

    // Function: Save visitors array to localStorage
    function saveVisitors(visitors) {
        localStorage.setItem('visitors', JSON.stringify(visitors));
    }

    // Function: Render Visitor Table Rows
    function renderVisitors(filterText = '') {
        const visitors = getVisitors();
        const filter = filterText.toLowerCase();

        // Filter visitors by Name or Phone
        const filteredVisitors = visitors.filter(v => 
            v.name.toLowerCase().includes(filter) || 
            v.phone.toLowerCase().includes(filter)
        );

        // Clear existing rows
        visitorTableBody.innerHTML = '';

        if (filteredVisitors.length === 0) {
            visitorTableBody.innerHTML = `
                <tr>
                    <td colspan="9" style="text-align: center; color: #777; padding: 1.5rem;">
                        ${filterText ? `No visitors found matching "${filterText}"` : 'No visitor records available.'}
                    </td>
                </tr>
            `;
            return;
        }

        // Render each visitor row
        filteredVisitors.forEach(v => {
            const tr = document.createElement('tr');

            tr.innerHTML = `
                <td>#${v.id}</td>
                <td><strong>${escapeHtml(v.name)}</strong></td>
                <td>${escapeHtml(v.phone)}</td>
                <td>${escapeHtml(v.purpose)}</td>
                <td>${escapeHtml(v.personToVisit)}</td>
                <td>${v.checkIn}</td>
                <td>${v.checkOut ? v.checkOut : '-'}</td>
                <td>
                    <span class="badge ${v.status === 'Inside' ? 'badge-inside' : 'badge-checked-out'}">
                        ${v.status}
                    </span>
                </td>
                <td>
                    ${v.status === 'Inside' 
                        ? `<button class="btn btn-danger" onclick="checkOutVisitor(${v.id})">Check Out</button>`
                        : `<span style="color: #999; font-size: 0.85rem;">N/A</span>`
                    }
                </td>
            `;

            visitorTableBody.appendChild(tr);
        });
    }

    // Function: Check-Out Visitor by ID
    window.checkOutVisitor = function(id) {
        if (!confirm('Are you sure you want to check out this visitor?')) {
            return;
        }

        const visitors = getVisitors();
        const index = visitors.findIndex(v => v.id === id);

        if (index !== -1) {
            visitors[index].checkOut = new Date().toLocaleString();
            visitors[index].status = 'Checked Out';
            saveVisitors(visitors);

            showAlert(`Visitor "${visitors[index].name}" checked out successfully!`, 'success');
            renderVisitors(searchInput.value.trim());
        }
    };

    // Function: Generate Sequential / Unique ID
    function generateId() {
        const visitors = getVisitors();
        return visitors.length > 0 ? Math.max(...visitors.map(v => v.id)) + 1 : 101;
    }

    // Function: Show Flash Alert Message
    function showAlert(message, type) {
        alertBox.className = `alert alert-${type}`;
        alertBox.textContent = message;
        alertBox.classList.remove('hidden');

        setTimeout(() => {
            alertBox.classList.add('hidden');
        }, 3500);
    }

    // Function: Escape HTML strings to prevent XSS
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Function: Populate initial demo data if empty
    function initLocalStorage() {
        if (!localStorage.getItem('visitors')) {
            const demoVisitors = [
                {
                    id: 101,
                    name: 'Alex Johnson',
                    phone: '9876543210',
                    personToVisit: 'Dr. Robert (Computer Dept)',
                    purpose: 'Project Guidance',
                    checkIn: new Date(Date.now() - 3600000).toLocaleString(),
                    checkOut: null,
                    status: 'Inside'
                },
                {
                    id: 102,
                    name: 'Maria Garcia',
                    phone: '9123456789',
                    personToVisit: 'Prof. Sarah (Library)',
                    purpose: 'Book Donation',
                    checkIn: new Date(Date.now() - 7200000).toLocaleString(),
                    checkOut: new Date(Date.now() - 1800000).toLocaleString(),
                    status: 'Checked Out'
                }
            ];
            saveVisitors(demoVisitors);
        }
    }
});
