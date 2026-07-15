<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sala de Butacas Responsiva</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --available: #4CAF50;
            --sold: #f44336;
            --selected: #2196F3;
            --background: #121212;
            --card-bg: #1e1e1e;
            --text: #ffffff;
        }
        
        body {
            background-color: var(--background);
            color: var(--text);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 20px 0;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px 0;
        }
        
        .theater-container {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            margin-bottom: 30px;
        }
        
        .screen {
            background: #616161;
            color: white;
            text-align: center;
            padding: 10px;
            margin-bottom: 40px;
            border-radius: 5px;
            position: relative;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        }
        
        .screen:before {
            content: "";
            position: absolute;
            top: -10px;
            left: 0;
            right: 0;
            height: 10px;
            background: #424242;
            border-radius: 5px 5px 0 0;
        }
        
        .row-label {
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
            width: 40px;
        }
        
        .seat {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background-color: var(--available);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            transition: all 0.2s;
            margin: 0 auto 8px;
            font-size: 8px;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .seat:hover {
            transform: scale(1.1);
        }
        
        .seat.sold {
            background-color: var(--sold);
            cursor: not-allowed;
        }
        
        .seat.sold::before {
            content: "✕";
            color: white;
            font-weight: bold;
            font-size: 8px;
        }
        
        .seat.sold .number {
            display: none;
        }
        
        .seat.selected {
            background-color: var(--selected);
            transform: scale(1.05);
        }
        
        .legend {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .legend-color {
            width: 20px;
            height: 20px;
            border-radius: 50%;
        }
        
        .controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 25px 0;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 10px 20px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background-color: var(--selected);
        }
        
        .btn-primary:hover {
            background-color: #0b7dda;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background-color: #757575;
        }
        
        .btn-secondary:hover {
            background-color: #616161;
            transform: translateY(-2px);
        }
        
        .stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 20px;
            flex-wrap: wrap;
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 8px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-value {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--selected);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .seat {
                width: 25px;
                height: 25px;
                font-size: 8px;
            }
            
            .row-label {
                width: 25px;
                font-size: 8px;
            }
            
            .screen {
                margin-bottom: 30px;
                font-size: 8px;
            }
        }
        
        @media (max-width: 576px) {
            .seat {
                width: 30px;
                height: 30px;
                font-size: 11px;
                margin-bottom: 6px;
            }
            
            .row-label {
                width: 30px;
                font-size: 13px;
            }
            
            .screen {
                margin-bottom: 25px;
                font-size: 13px;
                padding: 8px;
            }
            
            .theater-container {
                padding: 15px;
            }
            
            .stat-value {
                font-size: 1.5rem;
            }
            
            .btn {
                padding: 8px 16px;
                font-size: 14px;
            }
        }
        
        @media (max-width: 400px) {
            .seat {
                width: 26px;
                height: 26px;
                font-size: 10px;
            }
            
            .row-label {
                width: 26px;
                font-size: 12px;
            }
            
            .legend {
                gap: 10px;
            }
            
            .stats {
                gap: 15px;
            }
        }
        
        /* Animación de entrada */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .seat {
            animation: fadeIn 0.4s ease forwards;
        }
        
        .row:nth-child(1) .seat { animation-delay: 0.1s; }
        .row:nth-child(2) .seat { animation-delay: 0.2s; }
        .row:nth-child(3) .seat { animation-delay: 0.3s; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="mb-2"><i class="fas fa-film me-2"></i>Cine Premier</h1>
            <p class="lead">Sala de Butacas - Selecciona tus asientos</p>
        </div>
        
        <div class="theater-container">
            <div class="screen">
                <span>PANTALLA</span>
            </div>
            
            <div class="seating-area">
                <div class="row justify-content-center mb-4">
                    <div class="col-auto">
                        <div class="row-label">A</div>
                        <div class="d-flex flex-nowrap gap-2">
                            <div class="seat"><span class="number">1</span></div>
                            <div class="seat"><span class="number">2</span></div>
                            <div class="seat sold"><span class="number">3</span></div>
                            <div class="seat"><span class="number">4</span></div>
                            <div class="seat"><span class="number">5</span></div>
                            <div class="seat"><span class="number">6</span></div>
                            <div class="seat"><span class="number">7</span></div>
                            <div class="seat"><span class="number">8</span></div>
                            <div class="seat sold"><span class="number">9</span></div>
                            <div class="seat"><span class="number">10</span></div>
                            <div class="seat"><span class="number">11</span></div>
                            <div class="seat"><span class="number">12</span></div>
                        </div>
                    </div>
                </div>
                
                <div class="row justify-content-center mb-4">
                    <div class="col-auto">
                        <div class="row-label">B</div>
                        <div class="d-flex flex-nowrap gap-2">
                            <div class="seat"><span class="number">1</span></div>
                            <div class="seat"><span class="number">2</span></div>
                            <div class="seat"><span class="number">3</span></div>
                            <div class="seat sold"><span class="number">4</span></div>
                            <div class="seat"><span class="number">5</span></div>
                            <div class="seat"><span class="number">6</span></div>
                            <div class="seat"><span class="number">7</span></div>
                            <div class="seat"><span class="number">8</span></div>
                            <div class="seat"><span class="number">9</span></div>
                            <div class="seat sold"><span class="number">10</span></div>
                            <div class="seat"><span class="number">11</span></div>
                            <div class="seat"><span class="number">12</span></div>
                            <div class="seat"><span class="number">13</span></div>
                            <div class="seat"><span class="number">14</span></div>
                        </div>
                    </div>
                </div>
                
                <div class="row justify-content-center">
                    <div class="col-auto">
                        <div class="row-label">C</div>
                        <div class="d-flex flex-nowrap gap-2">
                            <div class="seat sold"><span class="number">1</span></div>
                            <div class="seat"><span class="number">2</span></div>
                            <div class="seat"><span class="number">3</span></div>
                            <div class="seat"><span class="number">4</span></div>
                            <div class="seat sold"><span class="number">5</span></div>
                            <div class="seat"><span class="number">6</span></div>
                            <div class="seat"><span class="number">7</span></div>
                            <div class="seat sold"><span class="number">8</span></div>
                            <div class="seat"><span class="number">9</span></div>
                            <div class="seat"><span class="number">10</span></div>
                            <div class="seat"><span class="number">11</span></div>
                            <div class="seat"><span class="number">12</span></div>
                            <div class="seat"><span class="number">13</span></div>
                            <div class="seat"><span class="number">14</span></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="legend">
                <div class="legend-item">
                    <div class="legend-color" style="background-color: var(--available);"></div>
                    <span>Disponible</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color" style="background-color: var(--sold);"></div>
                    <span>Vendida</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color" style="background-color: var(--selected);"></div>
                    <span>Seleccionada</span>
                </div>
            </div>
        </div>
        
        <div class="controls">
            <button class="btn btn-primary" id="selectSeats">
                <i class="fas fa-ticket-alt me-2"></i>Seleccionar Asientos
            </button>
            <button class="btn btn-secondary" id="resetSelection">
                <i class="fas fa-redo me-2"></i>Reiniciar Selección
            </button>
        </div>
        
        <div class="stats">
            <div class="stat-item">
                <div class="stat-value" id="availableSeats">34</div>
                <div>Disponibles</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" id="soldSeats">6</div>
                <div>Vendidas</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" id="selectedSeats">0</div>
                <div>Seleccionadas</div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const seats = document.querySelectorAll('.seat:not(.sold)');
            const soldSeats = document.querySelectorAll('.seat.sold');
            const availableSeatsElement = document.getElementById('availableSeats');
            const soldSeatsElement = document.getElementById('soldSeats');
            const selectedSeatsElement = document.getElementById('selectedSeats');
            const resetButton = document.getElementById('resetSelection');
            const selectButton = document.getElementById('selectSeats');
            
            let selectedSeats = 0;
            
            // Actualizar estadísticas iniciales
            updateStats();
            
            // Añadir evento de clic a cada asiento disponible
            seats.forEach(seat => {
                seat.addEventListener('click', function() {
                    if (this.classList.contains('selected')) {
                        this.classList.remove('selected');
                        selectedSeats--;
                    } else {
                        this.classList.add('selected');
                        selectedSeats++;
                    }
                    updateStats();
                });
            });
            
            // Reiniciar selección
            resetButton.addEventListener('click', function() {
                seats.forEach(seat => {
                    seat.classList.remove('selected');
                });
                selectedSeats = 0;
                updateStats();
            });
            
            // Simular selección de asientos
            selectButton.addEventListener('click', function() {
                if (selectedSeats > 0) {
                    alert(`Has seleccionado ${selectedSeats} asiento(s). ¡Disfruta de la función!`);
                    // En una aplicación real, aquí se procesaría la compra
                } else {
                    alert('Por favor, selecciona al menos un asiento.');
                }
            });
            
            function updateStats() {
                availableSeatsElement.textContent = seats.length - selectedSeats;
                soldSeatsElement.textContent = soldSeats.length;
                selectedSeatsElement.textContent = selectedSeats;
            }
        });
    </script>
</body>
</html>