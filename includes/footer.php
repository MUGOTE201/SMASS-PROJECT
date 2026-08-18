
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function searchTable() {
    var input = document.getElementById('searchInput');
    var filter = input.value.toUpperCase();
    var table = document.querySelector('table');
    var rows = table.querySelectorAll('tbody tr');
    
    rows.forEach(function(row) {
        var text = row.textContent.toUpperCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
}
</script>


<footer style="background: linear-gradient(135deg, #0d3b23 0%, #1a5f3a 50%, #0d3b23 100%); color: white; padding: 40px 0 20px; margin-top: 60px; text-align: center;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 40px; margin-bottom: 30px; text-align: left;">
            
            <!-- Brand Column -->
            <div>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                    <i class="fas fa-leaf" style="font-size: 2rem; color: #4CAF50; animation: float 3s ease-in-out infinite;"></i>
                    <h4 style="color: white; margin: 0; font-size: 1.5rem;">AgriSense</h4>
                </div>
                <p style="font-size: 0.95rem; opacity: 0.9; line-height: 1.8;">Smart Agriculture Management System for efficient farming and sustainable crop production.</p>
                <div style="display: flex; gap: 15px; margin-top: 15px;">
                    <a href="#" style="color: rgba(255,255,255,0.8); font-size: 1.3rem; transition: all 0.3s;"><i class="fab fa-facebook"></i></a>
                    <a href="#" style="color: rgba(255,255,255,0.8); font-size: 1.3rem; transition: all 0.3s;"><i class="fab fa-twitter"></i></a>
                    <a href="#" style="color: rgba(255,255,255,0.8); font-size: 1.3rem; transition: all 0.3s;"><i class="fab fa-linkedin"></i></a>
                    <a href="#" style="color: rgba(255,255,255,0.8); font-size: 1.3rem; transition: all 0.3s;"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="color: rgba(255,255,255,0.8); font-size: 1.3rem; transition: all 0.3s;"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <!-- Quick Links Column -->
            <div>
                <h4 style="color: white; margin-bottom: 18px; font-size: 1.1rem; border-bottom: 2px solid rgba(255,255,255,0.2); padding-bottom: 10px;">
                    <i class="fas fa-link"></i> Quick Links
                </h4>
                <ul style="list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                    <li><a href="dashboard.php" style="color: rgba(255,255,255,0.85); text-decoration: none; transition: all 0.3s; font-size: 0.95rem;"><i class="fas fa-chart-line" style="margin-right: 8px; font-size: 0.8rem;"></i>Dashboard</a></li>
                    <li><a href="lands.php" style="color: rgba(255,255,255,0.85); text-decoration: none; transition: all 0.3s; font-size: 0.95rem;"><i class="fas fa-tractor" style="margin-right: 8px; font-size: 0.8rem;"></i>Lands</a></li>
                    <li><a href="sensors.php" style="color: rgba(255,255,255,0.85); text-decoration: none; transition: all 0.3s; font-size: 0.95rem;"><i class="fas fa-microchip" style="margin-right: 8px; font-size: 0.8rem;"></i>Sensors</a></li>
                    <li><a href="actuators.php" style="color: rgba(255,255,255,0.85); text-decoration: none; transition: all 0.3s; font-size: 0.95rem;"><i class="fas fa-cogs" style="margin-right: 8px; font-size: 0.8rem;"></i>Actuators</a></li>
                    <li><a href="irrigation.php" style="color: rgba(255,255,255,0.85); text-decoration: none; transition: all 0.3s; font-size: 0.95rem;"><i class="fas fa-water" style="margin-right: 8px; font-size: 0.8rem;"></i>Irrigation</a></li>
                    <li><a href="alerts.php" style="color: rgba(255,255,255,0.85); text-decoration: none; transition: all 0.3s; font-size: 0.95rem;"><i class="fas fa-bell" style="margin-right: 8px; font-size: 0.8rem;"></i>Alerts</a></li>
                    <li><a href="crops.php" style="color: rgba(255,255,255,0.85); text-decoration: none; transition: all 0.3s; font-size: 0.95rem;"><i class="fas fa-corn" style="margin-right: 8px; font-size: 0.8rem;"></i>Crops</a></li>
                    <li><a href="soil.php" style="color: rgba(255,255,255,0.85); text-decoration: none; transition: all 0.3s; font-size: 0.95rem;"><i class="fas fa-flask" style="margin-right: 8px; font-size: 0.8rem;"></i>Soil</a></li>
                    <li><a href="weather.php" style="color: rgba(255,255,255,0.85); text-decoration: none; transition: all 0.3s; font-size: 0.95rem;"><i class="fas fa-cloud-sun" style="margin-right: 8px; font-size: 0.8rem;"></i>Weather</a></li>
                    <li><a href="farmers.php" style="color: rgba(255,255,255,0.85); text-decoration: none; transition: all 0.3s; font-size: 0.95rem;"><i class="fas fa-cloud-sun" style="margin-right: 8px; font-size: 0.8rem;"></i>Farmers</a></li>
                </ul>
            </div>
            
            <!-- About Column -->
            <div>
                <h4 style="color: white; margin-bottom: 18px; font-size: 1.1rem; border-bottom: 2px solid rgba(255,255,255,0.2); padding-bottom: 10px;">
                    <i class="fas fa-info-circle"></i> About
                </h4>
                <p style="font-size: 0.95rem; opacity: 0.9; line-height: 1.8;">AgriSense is designed to help farmers monitor crops, soil conditions, weather patterns, and automate irrigation systems in real-time.</p>
                <div style="margin-top: 15px; padding: 12px 15px; background: rgba(255,255,255,0.1); border-radius: 8px;">
                    <p style="font-size: 0.85rem; opacity: 0.9; margin: 0;">
                        <i class="fas fa-clock" style="margin-right: 8px;"></i> 24/7 Real-time Monitoring
                    </p>
                    <p style="font-size: 0.85rem; opacity: 0.9; margin: 5px 0 0;">
                        <i class="fas fa-wifi" style="margin-right: 8px;"></i> IoT Enabled System
                    </p>
                </div>
            </div>
        </div>
        
        <hr style="border: 1px solid rgba(255,255,255,0.15); margin: 30px 0 20px;">
        
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; font-size: 0.9rem; opacity: 0.8;">
            <p style="margin: 0;">&copy; 2026 AgriSense - Smart Agriculture System. All rights reserved.</p>
            <p style="margin: 0;">
                <i class="fas fa-code" style="margin-right: 5px;"></i> Built with 
                <i class="fas fa-heart" style="color: #ff6b6b; margin: 0 3px;"></i> 
                for sustainable farming
            </p>
        </div>
    </div>
</footer>

<style>
    /* Footer hover effects */
    footer a:hover {
        color: #4CAF50 !important;
        transform: translateX(3px);
    }
    
    footer .fab:hover {
        color: #4CAF50 !important;
        transform: scale(1.2);
    }
    
    /* Float animation for leaf */
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
    
    /* Responsive footer */
    @media (max-width: 768px) {
        footer .container > div:first-child {
            grid-template-columns: 1fr !important;
            text-align: center;
        }
        
        footer ul {
            grid-template-columns: 1fr 1fr !important;
            text-align: center;
        }
        
        footer .fa-leaf {
            animation: none !important;
        }
        
        footer div:last-child {
            justify-content: center !important;
            text-align: center;
        }
    }
    
    @media (max-width: 480px) {
        footer ul {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<script>
// Auto-hide alerts after 4 seconds with fade
setTimeout(function() {
    var alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function(alert) {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(function() { alert.remove(); }, 500);
    });
}, 4000);
</script>

<script>
function exportToExcel(tableId, filename) {
    var table = document.querySelector('table');
    if (!table) return;
    
    var html = table.outerHTML;
    var url = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);
    
    var a = document.createElement('a');
    a.href = url;
    a.download = filename + '.xls';
    a.click();
}

function printTable() {
    window.print();
}
</script>

</body>
</html>