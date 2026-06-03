// script.js

// Function to initialize event listeners
function initializeUI() {
    // Get the "Add" button and add a click event listener
    const addButton = document.querySelector('.add-f79dc258934c');
    if (addButton) {
        addButton.addEventListener('click', function() {
            console.log('Add button clicked!');
            // Add your logic here
        });
    }

    // Get the "Upload" button and add a click event listener
    const uploadButton = document.querySelector('.upload-e3bc0804da17');
    if (uploadButton) {
        uploadButton.addEventListener('click', function() {
            console.log('Upload button clicked!');
            // Add your logic here
        });
    }

    // Get the "Next" button and add a click event listener
    const nextButton = document.querySelector('.next-f79d2e9037cc');
    if (nextButton) {
        nextButton.addEventListener('click', function() {
            console.log('Next button clicked!');
            // Add your logic here
        });
    }

    // Get the "Review" button and add a click event listener
    const reviewButton = document.querySelector('.review-f79d2e9037c9');
    if (reviewButton) {
        reviewButton.addEventListener('click', function() {
            console.log('Review button clicked!');
            // Add your logic here
        });
    }
}

// Call the function to initialize the UI
document.addEventListener('DOMContentLoaded', initializeUI);