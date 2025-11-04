document.getElementById('complaintForm').addEventListener('submit', function (event) {
    event.preventDefault(); // Prevent form submission

    // Get form values
    const studentName = document.getElementById('student_name').value;
    const studentEmail = document.getElementById('student_email').value;
    const complaintType = document.getElementById('complaint_type').value;
    const complaintDetails = document.getElementById('complaint_details').value;

    // Simulate sending data to the server
    console.log('Complaint Submitted:', {
        studentName,
        studentEmail,
        complaintType,
        complaintDetails
    });

    // Show success message
    const successMessage = document.getElementById('successMessage');
    successMessage.style.display = 'block';

    // Hide the form
    document.getElementById('complaintForm').style.display = 'none';

    // Clear the form
    document.getElementById('complaintForm').reset();
});