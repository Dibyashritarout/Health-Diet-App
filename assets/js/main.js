// Health Diet App - Main JavaScript

// Smooth scrolling for anchor links
document.addEventListener('DOMContentLoaded', function() {
    // Add active class to current nav item
    const currentLocation = window.location.pathname.split('/').pop();
    const menuItems = document.querySelectorAll('.nav-menu a');
    
    menuItems.forEach(item => {
        if (item.getAttribute('href') === currentLocation) {
            item.classList.add('active');
        }
    });

    // Mobile menu toggle
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const navMenu = document.querySelector('.nav-menu');
    
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            this.classList.toggle('active');
        });
    }

    // Animate progress bars
    animateProgressBars();

    // Auto-calculate nutrition from serving size
    setupNutritionCalculator();

    // Setup confirmation dialogs
    setupConfirmations();

    // Setup charts if on dashboard
    if (document.getElementById('nutritionChart')) {
        initializeCharts();
    }

    // Setup tooltips
    setupTooltips();
});

// Animate progress bars
function animateProgressBars() {
    const progressBars = document.querySelectorAll('.progress-fill');
    
    progressBars.forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0';
        
        setTimeout(() => {
            bar.style.width = width;
        }, 100);
    });
}

// Nutrition calculator for serving sizes
function setupNutritionCalculator() {
    const servingSizeInput = document.getElementById('serving_size');
    const caloriesInput = document.getElementById('calories');
    const proteinInput = document.getElementById('protein');
    const carbsInput = document.getElementById('carbs');
    const fatsInput = document.getElementById('fats');

    if (servingSizeInput && caloriesInput) {
        const baseValues = {
            calories: 0,
            protein: 0,
            carbs: 0,
            fats: 0
        };

        // Store base values on first input
        [caloriesInput, proteinInput, carbsInput, fatsInput].forEach(input => {
            if (input) {
                input.addEventListener('blur', function() {
                    if (this.value && !baseValues[this.id]) {
                        baseValues[this.id] = parseFloat(this.value);
                    }
                });
            }
        });

        // Calculate based on serving size
        servingSizeInput.addEventListener('input', function() {
            const multiplier = parseFloat(this.value) || 1;
            
            if (baseValues.calories) caloriesInput.value = (baseValues.calories * multiplier).toFixed(1);
            if (baseValues.protein) proteinInput.value = (baseValues.protein * multiplier).toFixed(1);
            if (baseValues.carbs) carbsInput.value = (baseValues.carbs * multiplier).toFixed(1);
            if (baseValues.fats) fatsInput.value = (baseValues.fats * multiplier).toFixed(1);
        });
    }
}

// Setup confirmation dialogs
function setupConfirmations() {
    const deleteButtons = document.querySelectorAll('.btn-delete, [data-confirm]');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const message = this.getAttribute('data-confirm') || 'Are you sure you want to delete this?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });
}

// Initialize charts
function initializeCharts() {
    const canvas = document.getElementById('nutritionChart');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    const protein = parseFloat(canvas.dataset.protein) || 0;
    const carbs = parseFloat(canvas.dataset.carbs) || 0;
    const fats = parseFloat(canvas.dataset.fats) || 0;

    drawPieChart(ctx, [protein, carbs, fats], ['Protein', 'Carbs', 'Fats'], ['#667eea', '#764ba2', '#f093fb']);
}

// Simple pie chart drawing
function drawPieChart(ctx, data, labels, colors) {
    const total = data.reduce((sum, val) => sum + val, 0);
    if (total === 0) return;

    const centerX = ctx.canvas.width / 2;
    const centerY = ctx.canvas.height / 2;
    const radius = Math.min(centerX, centerY) - 10;

    let currentAngle = -Math.PI / 2;

    data.forEach((value, index) => {
        const sliceAngle = (2 * Math.PI * value) / total;
        
        ctx.beginPath();
        ctx.moveTo(centerX, centerY);
        ctx.arc(centerX, centerY, radius, currentAngle, currentAngle + sliceAngle);
        ctx.closePath();
        
        ctx.fillStyle = colors[index];
        ctx.fill();
        
        currentAngle += sliceAngle;
    });
}

// Setup tooltips
function setupTooltips() {
    const tooltips = document.querySelectorAll('[data-tooltip]');
    
    tooltips.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltipText = this.getAttribute('data-tooltip');
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.textContent = tooltipText;
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
            
            this._tooltip = tooltip;
        });
        
        element.addEventListener('mouseleave', function() {
            if (this._tooltip) {
                this._tooltip.remove();
                this._tooltip = null;
            }
        });
    });
}

// BMI Calculator
function calculateBMI(weight, height) {
    if (!weight || !height) return null;
    const heightInMeters = height / 100;
    return (weight / (heightInMeters * heightInMeters)).toFixed(1);
}

// Update BMI on profile page
const weightInput = document.getElementById('weight');
const heightInput = document.getElementById('height');
const bmiDisplay = document.getElementById('bmi-display');

if (weightInput && heightInput && bmiDisplay) {
    [weightInput, heightInput].forEach(input => {
        input.addEventListener('input', function() {
            const weight = parseFloat(weightInput.value);
            const height = parseFloat(heightInput.value);
            const bmi = calculateBMI(weight, height);
            
            if (bmi) {
                let category = '';
                if (bmi < 18.5) category = 'Underweight';
                else if (bmi < 25) category = 'Normal weight';
                else if (bmi < 30) category = 'Overweight';
                else category = 'Obese';
                
                bmiDisplay.innerHTML = `<strong>BMI:</strong> ${bmi} (${category})`;
            }
        });
    });
}

// Meal search/filter
const mealSearch = document.getElementById('meal-search');
if (mealSearch) {
    mealSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const mealCards = document.querySAll('.meal-card');
        
        mealCards.forEach(card => {
            const mealName = card.querySelector('h3').textContent.toLowerCase();
            if (mealName.includes(searchTerm)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });
}

// Form validation
const forms = document.querySelectorAll('form');
forms.forEach(form => {
    form.addEventListener('submit', function(e) {
        const requiredFields = this.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('error');
            } else {
                field.classList.remove('error');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields');
        }
    });
});

// Quick stats animation
function animateValue(element, start, end, duration) {
    const range = end - start;
    const increment = range / (duration / 16);
    let current = start;
    
    const timer = setInterval(() => {
        current += increment;
        if ((increment > 0 && current >= end) || (increment < 0 && current <= end)) {
            current = end;
            clearInterval(timer);
        }
        element.textContent = Math.round(current);
    }, 16);
}

// Animate stats on page load
const statValues = document.querySelectorAll('.stat-value');
statValues.forEach(stat => {
    const value = parseFloat(stat.textContent);
    if (!isNaN(value)) {
        stat.textContent = '0';
        setTimeout(() => animateValue(stat, 0, value, 1000), 200);
    }
});

// Local storage for recent meals (quick add)
function saveRecentMeal(mealData) {
    let recentMeals = JSON.parse(localStorage.getItem('recentMeals')) || [];
    recentMeals.unshift(mealData);
    recentMeals = recentMeals.slice(0, 5); // Keep only last 5
    localStorage.setItem('recentMeals', JSON.stringify(recentMeals));
}

function loadRecentMeals() {
    return JSON.parse(localStorage.getItem('recentMeals')) || [];
}

// Quick add recent meal
const quickAddContainer = document.getElementById('quick-add-meals');
if (quickAddContainer) {
    const recentMeals = loadRecentMeals();
    if (recentMeals.length > 0) {
        quickAddContainer.innerHTML = '<h3>Quick Add Recent Meals</h3>';
        recentMeals.forEach(meal => {
            const button = document.createElement('button');
            button.className = 'btn btn-quick-add';
            button.textContent = meal.name;
            button.onclick = () => fillMealForm(meal);
            quickAddContainer.appendChild(button);
        });
    }
}

function fillMealForm(meal) {
    document.getElementById('meal_name').value = meal.name;
    document.getElementById('calories').value = meal.calories;
    document.getElementById('protein').value = meal.protein;
    document.getElementById('carbs').value = meal.carbs;
    document.getElementById('fats').value = meal.fats;
}

// Dark mode toggle
const darkModeToggle = document.getElementById('dark-mode-toggle');
if (darkModeToggle) {
    // Check for saved preference
    if (localStorage.getItem('darkMode') === 'enabled') {
        document.body.classList.add('dark-mode');
        darkModeToggle.checked = true;
    }
    
    darkModeToggle.addEventListener('change', function() {
        if (this.checked) {
            document.body.classList.add('dark-mode');
            localStorage.setItem('darkMode', 'enabled');
        } else {
            document.body.classList.remove('dark-mode');
            localStorage.setItem('darkMode', 'disabled');
        }
    });
}

// Print functionality
function printDashboard() {
    window.print();
}

// Export data as CSV
function exportMealsCSV() {
    const meals = [];
    document.querySelectorAll('.meal-card').forEach(card => {
        const name = card.querySelector('h3').textContent;
        const time = card.querySelector('.meal-time').textContent;
        const nutrition = Array.from(card.querySelectorAll('.nutrition-item')).map(item => item.textContent);
        meals.push([name, time, ...nutrition].join(','));
    });
    
    const csv = 'Meal Name,Time,Calories,Protein,Carbs,Fats\n' + meals.join('\n');
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `meals_${new Date().toISOString().split('T')[0]}.csv`;
    a.click();
}

// Notification system
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Check if notification should be shown
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('success')) {
    showNotification(urlParams.get('success'), 'success');
}
if (urlParams.get('error')) {
    showNotification(urlParams.get('error'), 'error');
}
