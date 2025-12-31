-- Create database (run this separately if needed)
-- CREATE DATABASE review_app;

-- Connect to the database and run the following:

-- Create reviews table
CREATE TABLE IF NOT EXISTS reviews (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    rating INTEGER NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create index on created_at for faster sorting
CREATE INDEX idx_reviews_created_at ON reviews(created_at DESC);

-- Insert sample data
INSERT INTO reviews (name, email, rating, comment) VALUES
('John Doe', 'john@example.com', 5, 'Excellent service! Very satisfied with the product.'),
('Jane Smith', 'jane@example.com', 4, 'Good experience overall. Would recommend.'),
('Mike Johnson', 'mike@example.com', 3, 'Average. Could be better in some areas.');
