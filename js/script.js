// Login page functions
function showAdminLogin() {
    document.getElementById('adminLoginModal').style.display = 'block';
}

function showStudentLogin() {
    document.getElementById('studentLoginModal').style.display = 'block';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function showAdminLoginForm(department) {
    document.getElementById('departmentSelection').style.display = 'none';
    document.getElementById('adminLoginForm').style.display = 'block';
    document.getElementById('selectedDept').textContent = department + ' Department Login';
    document.getElementById('department').value = department;
}

function goBackToDepartments() {
    document.getElementById('departmentSelection').style.display = 'block';
    document.getElementById('adminLoginForm').style.display = 'none';
}

// Close modals when clicking outside
window.onclick = function(event) {
    const modals = document.getElementsByClassName('modal');
    for (let i = 0; i < modals.length; i++) {
        if (event.target == modals[i]) {
            modals[i].style.display = 'none';
        }
    }
}
