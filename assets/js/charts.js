// Health Diet App - Charts and Visualizations

// Simple Chart Library for Health Diet App
class HealthChart {
    constructor(canvasId) {
        this.canvas = document.getElementById(canvasId);
        if (!this.canvas) return;
        this.ctx = this.canvas.getContext('2d');
        this.width = this.canvas.width;
        this.height = this.canvas.height;
    }

    // Draw a donut chart
    drawDonutChart(data, labels, colors) {
        const total = data.reduce((sum, val) => sum + val, 0);
        if (total === 0) return;

        const centerX = this.width / 2;
        const centerY = this.height / 2;
        const outerRadius = Math.min(centerX, centerY) - 20;
        const innerRadius = outerRadius * 0.6;

        let currentAngle = -Math.PI / 2;

        data.forEach((value, index) => {
            const sliceAngle = (2 * Math.PI * value) / total;
            
            // Draw outer arc
            this.ctx.beginPath();
            this.ctx.arc(centerX, centerY, outerRadius, currentAngle, currentAngle + sliceAngle);
            this.ctx.arc(centerX, centerY, innerRadius, currentAngle + sliceAngle, currentAngle, true);
            this.ctx.closePath();
            
            this.ctx.fillStyle = colors[index];
            this.ctx.fill();
            
            // Draw label
            const labelAngle = currentAngle + sliceAngle / 2;
            const labelRadius = outerRadius + 30;
            const labelX = centerX + Math.cos(labelAngle) * labelRadius;
            const labelY = centerY + Math.sin(labelAngle) * labelRadius;
            
            this.ctx.fillStyle = '#2d3748';
            this.ctx.font = '12px Arial';
            this.ctx.textAlign = 'center';
            this.ctx.fillText(`${labels[index]}: ${value}g`, labelX, labelY);
            
            currentAngle += sliceAngle;
        });

        // Draw center text
        this.ctx.fillStyle = '#2d3748';
        this.ctx.font = 'bold 16px Arial';
        this.ctx.textAlign = 'center';
        this.ctx.fillText('Total', centerX, centerY - 10);
        this.ctx.fillText(`${total}g`, centerX, centerY + 10);
    }

    // Draw a bar chart
    drawBarChart(data, labels, color) {
        const padding = 40;
        const chartWidth = this.width - padding * 2;
        const chartHeight = this.height - padding * 2;
        const barWidth = chartWidth / data.length - 10;
        const maxValue = Math.max(...data);

        // Draw axes
        this.ctx.strokeStyle = '#e2e8f0';
        this.ctx.lineWidth = 2;
        this.ctx.beginPath();
        this.ctx.moveTo(padding, padding);
        this.ctx.lineTo(padding, this.height - padding);
        this.ctx.lineTo(this.width - padding, this.height - padding);
        this.ctx.stroke();

        // Draw bars
        data.forEach((value, index) => {
            const barHeight = (value / maxValue) * chartHeight;
            const x = padding + index * (barWidth + 10) + 5;
            const y = this.height - padding - barHeight;

            // Draw bar
            this.ctx.fillStyle = color;
            this.ctx.fillRect(x, y, barWidth, barHeight);

            // Draw value on top
            this.ctx.fillStyle = '#2d3748';
            this.ctx.font = '12px Arial';
            this.ctx.textAlign = 'center';
            this.ctx.fillText(value, x + barWidth / 2, y - 5);

            // Draw label
            this.ctx.fillText(labels[index], x + barWidth / 2, this.height - padding + 20);
        });
    }

    // Draw a line chart
    drawLineChart(data, labels, color) {
        const padding = 40;
        const chartWidth = this.width - padding * 2;
        const chartHeight = this.height - padding * 2;
        const maxValue = Math.max(...data);
        const pointSpacing = chartWidth / (data.length - 1);

        // Draw axes
        this.ctx.strokeStyle = '#e2e8f0';
        this.ctx.lineWidth = 2;
        this.ctx.beginPath();
        this.ctx.moveTo(padding, padding);
        this.ctx.lineTo(padding, this.height - padding);
        this.ctx.lineTo(this.width - padding, this.height - padding);
        this.ctx.stroke();

        // Draw line
        this.ctx.strokeStyle = color;
        this.ctx.lineWidth = 3;
        this.ctx.beginPath();

        data.forEach((value, index) => {
            const x = padding + index * pointSpacing;
            const y = this.height - padding - (value / maxValue) * chartHeight;

            if (index === 0) {
                this.ctx.moveTo(x, y);
            } else {
                this.ctx.lineTo(x, y);
            }
        });

        this.ctx.stroke();

        // Draw points
        data.forEach((value, index) => {
            const x = padding + index * pointSpacing;
            const y = this.height - padding - (value / maxValue) * chartHeight;

            this.ctx.fillStyle = color;
            this.ctx.beginPath();
            this.ctx.arc(x, y, 5, 0, 2 * Math.PI);
            this.ctx.fill();

            // Draw label
            this.ctx.fillStyle = '#2d3748';
            this.ctx.font = '10px Arial';
            this.ctx.textAlign = 'center';
            this.ctx.fillText(labels[index], x, this.height - padding + 20);
        });
    }

    // Clear canvas
    clear() {
        this.ctx.clearRect(0, 0, this.width, this.height);
    }
}

// Initialize charts on dashboard
document.addEventListener('DOMContentLoaded', function() {
    // Nutrition distribution chart
    const nutritionCanvas = document.getElementById('nutritionChart');
    if (nutritionCanvas) {
        const chart = new HealthChart('nutritionChart');
        const protein = parseFloat(nutritionCanvas.dataset.protein) || 0;
        const carbs = parseFloat(nutritionCanvas.dataset.carbs) || 0;
        const fats = parseFloat(nutritionCanvas.dataset.fats) || 0;
        
        chart.drawDonutChart(
            [protein, carbs, fats],
            ['Protein', 'Carbs', 'Fats'],
            ['#667eea', '#764ba2', '#f093fb']
        );
    }

    // Weekly progress chart
    const weeklyCanvas = document.getElementById('weeklyChart');
    if (weeklyCanvas) {
        const chart = new HealthChart('weeklyChart');
        const weeklyData = JSON.parse(weeklyCanvas.dataset.weekly || '[]');
        
        if (weeklyData.length > 0) {
            const calories = weeklyData.map(d => d.calories);
            const labels = weeklyData.map(d => d.day);
            
            chart.drawLineChart(calories, labels, '#667eea');
        }
    }

    // Daily macros comparison
    const macrosCanvas = document.getElementById('macrosChart');
    if (macrosCanvas) {
        const chart = new HealthChart('macrosChart');
        const actual = JSON.parse(macrosCanvas.dataset.actual || '[]');
        const target = JSON.parse(macrosCanvas.dataset.target || '[]');
        
        // Draw comparison bars
        drawComparisonChart(chart, actual, target);
    }
});

// Draw comparison chart (actual vs target)
function drawComparisonChart(chart, actual, target) {
    const padding = 60;
    const chartWidth = chart.width - padding * 2;
    const chartHeight = chart.height - padding * 2;
    const barWidth = 30;
    const groupSpacing = 80;
    const maxValue = Math.max(...actual, ...target);

    const labels = ['Protein', 'Carbs', 'Fats'];
    const colors = ['#667eea', '#764ba2'];

    // Draw axes
    chart.ctx.strokeStyle = '#e2e8f0';
    chart.ctx.lineWidth = 2;
    chart.ctx.beginPath();
    chart.ctx.moveTo(padding, padding);
    chart.ctx.lineTo(padding, chart.height - padding);
    chart.ctx.lineTo(chart.width - padding, chart.height - padding);
    chart.ctx.stroke();

    // Draw bars
    actual.forEach((value, index) => {
        const x = padding + index * groupSpacing + 20;
        
        // Actual value bar
        const actualHeight = (actual[index] / maxValue) * chartHeight;
        const actualY = chart.height - padding - actualHeight;
        chart.ctx.fillStyle = colors[0];
        chart.ctx.fillRect(x, actualY, barWidth, actualHeight);
        
        // Target value bar
        const targetHeight = (target[index] / maxValue) * chartHeight;
        const targetY = chart.height - padding - targetHeight;
        chart.ctx.fillStyle = colors[1];
        chart.ctx.fillRect(x + barWidth + 5, targetY, barWidth, targetHeight);
        
        // Draw labels
        chart.ctx.fillStyle = '#2d3748';
        chart.ctx.font = '12px Arial';
        chart.ctx.textAlign = 'center';
        chart.ctx.fillText(labels[index], x + barWidth, chart.height - padding + 20);
    });

    // Draw legend
    chart.ctx.fillStyle = colors[0];
    chart.ctx.fillRect(chart.width - 150, 20, 20, 20);
    chart.ctx.fillStyle = '#2d3748';
    chart.ctx.font = '12px Arial';
    chart.ctx.textAlign = 'left';
    chart.ctx.fillText('Actual', chart.width - 125, 35);

    chart.ctx.fillStyle = colors[1];
    chart.ctx.fillRect(chart.width - 150, 45, 20, 20);
    chart.ctx.fillStyle = '#2d3748';
    chart.ctx.fillText('Target', chart.width - 125, 60);
}
