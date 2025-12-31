// API endpoint URL
const API_URL = 'api/reviews.php';

// DOM Elements
const reviewForm = document.getElementById('reviewForm');
const reviewsList = document.getElementById('reviewsList');
const formMessage = document.getElementById('formMessage');
const reviewCount = document.getElementById('reviewCount');

// Load reviews on page load
document.addEventListener('DOMContentLoaded', () => {
    loadReviews();
});

// Handle form submission
reviewForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    // Get form data
    const formData = {
        name: document.getElementById('name').value.trim(),
        email: document.getElementById('email').value.trim(),
        rating: document.querySelector('input[name="rating"]:checked')?.value,
        comment: document.getElementById('comment').value.trim()
    };

    // Validate rating
    if (!formData.rating) {
        showMessage('Please select a rating', 'error');
        return;
    }

    try {
        // Submit review
        const response = await fetch(API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        });

        const result = await response.json();

        if (result.success) {
            showMessage('Review submitted successfully!', 'success');
            reviewForm.reset();

            // Reset star rating visual
            document.querySelectorAll('input[name="rating"]').forEach(input => {
                input.checked = false;
            });

            // Reload reviews
            loadReviews();
        } else {
            showMessage(result.error || 'Failed to submit review', 'error');
        }
    } catch (error) {
        showMessage('Error submitting review. Please try again.', 'error');
        console.error('Error:', error);
    }
});

// Load and display reviews
async function loadReviews() {
    try {
        const response = await fetch(API_URL);
        const result = await response.json();

        if (result.success && result.data) {
            displayReviews(result.data);
        } else {
            reviewsList.innerHTML = '<div class="no-reviews">No reviews yet. Be the first to review!</div>';
        }
    } catch (error) {
        reviewsList.innerHTML = '<div class="error">Error loading reviews. Please refresh the page.</div>';
        console.log('Error loading reviews:', error);
    }
}

// Display reviews in the DOM
function displayReviews(reviews) {
    if (reviews.length === 0) {
        reviewsList.innerHTML = '<div class="no-reviews">No reviews yet. Be the first to review!</div>';
        reviewCount.textContent = '';
        return;
    }

    reviewCount.textContent = `(${reviews.length})`;

    const reviewsHTML = reviews.map(review => `
        <div class="review-card">
            <div class="review-header">
                <div class="reviewer-info">
                    <h3>${escapeHtml(review.name)}</h3>
                    <div class="reviewer-email">${escapeHtml(review.email)}</div>
                </div>
                <div class="review-date">${review.created_at}</div>
            </div>
            <div class="review-stars">
                ${generateStars(review.rating)}
            </div>
            <div class="review-comment">
                ${escapeHtml(review.comment)}
            </div>
        </div>
    `).join('');

    reviewsList.innerHTML = reviewsHTML;
}

// Generate star rating HTML
function generateStars(rating) {
    const fullStars = '★'.repeat(rating);
    const emptyStars = '☆'.repeat(5 - rating);
    return fullStars + emptyStars;
}

// Show success/error message
function showMessage(message, type) {
    formMessage.textContent = message;
    formMessage.className = `message ${type}`;

    // Auto-hide after 5 seconds
    setTimeout(() => {
        formMessage.className = 'message';
    }, 5000);
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
