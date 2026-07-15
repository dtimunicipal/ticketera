<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoom SVG - Ejemplo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            border-radius: 10px;
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .description {
            font-size: 1.1rem;
            max-width: 800px;
            margin: 0 auto 20px;
            color: #f0f0f0;
        }
        
        .container {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
            }
        }
        
        .content {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }
        
        .svg-container {
            width: 100%;
            height: 500px;
            border: 2px dashed #ddd;
            border-radius: 8px;
            overflow: auto;
            padding: 20px;
            background-color: #f9f9f9;
            position: relative;
        }
        
        .svg-wrapper {
            display: inline-block;
            transition: transform 0.3s ease;
        }
        
        svg {
            display: block;
            max-width: 100%;
        }
        
        .controls {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }
        
        .control-group {
            margin-bottom: 25px;
        }
        
        h2 {
            color: #2c3e50;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #eee;
        }
        
        .zoom-controls {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        button {
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            background-color: #3498db;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            flex: 1;
            min-width: 120px;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        #zoomIn {
            background-color: #2ecc71;
        }
        
        #zoomOut {
            background-color: #e74c3c;
        }
        
        #resetZoom {
            background-color: #f39c12;
        }
        
        .slider-container {
            margin-top: 20px;
        }
        
        input[type="range"] {
            width: 100%;
            height: 8px;
            border-radius: 4px;
            background: #ddd;
            outline: none;
            -webkit-appearance: none;
        }
        
        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #3498db;
            cursor: pointer;
        }
        
        .zoom-level {
            text-align: center;
            font-size: 1.2rem;
            font-weight: bold;
            margin-top: 10px;
            color: #2c3e50;
        }
        
        .instructions {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #3498db;
            margin-top: 20px;
        }
        
        .instructions h3 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .instructions ul {
            padding-left: 20px;
        }
        
        .instructions li {
            margin-bottom: 8px;
        }
        
        .info-box {
            background-color: #e8f4fc;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            border-left: 4px solid #3498db;
        }
        
        footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #7f8c8d;
        }
        
        .current-zoom {
            font-size: 1.1rem;
            background-color: #f1f8ff;
            padding: 10px;
            border-radius: 6px;
            text-align: center;
            margin-top: 15px;
            border: 1px solid #d1e3ff;
        }
    </style>
</head>
<body>
    <header>
        <h1>Zoom Selectivo en SVG</h1>
        <p class="description">Ejemplo de aplicación de zoom en un elemento SVG sin afectar el resto de la página</p>
    </header>
    
    <div class="container">
        <div class="content">
            <h2>SVG Interactivo</h2>
            <p>El siguiente gráfico SVG se puede escalar independientemente del contenido de la página:</p>
            
            <div class="svg-container">
                <div class="svg-wrapper" id="svgWrapper">
                    <svg id="interactiveSVG" width="800" height="400" viewBox="0 0 800 400">
                        <!-- Fondo -->
                        <rect width="800" height="400" fill="#f0f8ff"/>
                        
                        <!-- Título del gráfico -->
                        <text x="400" y="30" font-family="Arial" font-size="24" text-anchor="middle" fill="#2c3e50">
                            Gráfico SVG Interactivo
                        </text>
                        
                        <!-- Eje X -->
                        <line x1="50" y1="350" x2="750" y2="350" stroke="#2c3e50" stroke-width="2"/>
                        <text x="400" y="390" font-family="Arial" font-size="16" text-anchor="middle" fill="#2c3e50">
                            Meses del año
                        </text>
                        
                        <!-- Eje Y -->
                        <line x1="50" y1="50" x2="50" y2="350" stroke="#2c3e50" stroke-width="2"/>
                        <text x="20" y="200" font-family="Arial" font-size="16" text-anchor="middle" fill="#2c3e50" transform="rotate(-90, 20, 200)">
                            Ventas (miles)
                        </text>
                        
                        <!-- Marcas del eje X -->
                        <g id="xAxisLabels">
                            <text x="100" y="370" font-family="Arial" font-size="14" text-anchor="middle" fill="#2c3e50">Ene</text>
                            <text x="200" y="370" font-family="Arial" font-size="14" text-anchor="middle" fill="#2c3e50">Feb</text>
                            <text x="300" y="370" font-family="Arial" font-size="14" text-anchor="middle" fill="#2c3e50">Mar</text>
                            <text x="400" y="370" font-family="Arial" font-size="14" text-anchor="middle" fill="#2c3e50">Abr</text>
                            <text x="500" y="370" font-family="Arial" font-size="14" text-anchor="middle" fill="#2c3e50">May</text>
                            <text x="600" y="370" font-family="Arial" font-size="14" text-anchor="middle" fill="#2c3e50">Jun</text>
                            <text x="700" y="370" font-family="Arial" font-size="14" text-anchor="middle" fill="#2c3e50">Jul</text>
                        </g>
                        
                        <!-- Marcas del eje Y -->
                        <g id="yAxisLabels">
                            <text x="30" y="350" font-family="Arial" font-size="14" text-anchor="end" fill="#2c3e50">0</text>
                            <text x="30" y="280" font-family="Arial" font-size="14" text-anchor="end" fill="#2c3e50">20</text>
                            <text x="30" y="210" font-family="Arial" font-size="14" text-anchor="end" fill="#2c3e50">40</text>
                            <text x="30" y="140" font-family="Arial" font-size="14" text-anchor="end" fill="#2c3e50">60</text>
                            <text x="30" y="70" font-family="Arial" font-size="14" text-anchor="end" fill="#2c3e50">80</text>
                        </g>
                        
                        <!-- Líneas horizontales de la cuadrícula -->
                        <g id="gridLines">
                            <line x1="50" y1="280" x2="750" y2="280" stroke="#ddd" stroke-width="1"/>
                            <line x1="50" y1="210" x2="750" y2="210" stroke="#ddd" stroke-width="1"/>
                            <line x1="50" y1="140" x2="750" y2="140" stroke="#ddd" stroke-width="1"/>
                            <line x1="50" y1="70" x2="750" y2="70" stroke="#ddd" stroke-width="1"/>
                        </g>
                        
                        <!-- Datos del gráfico de líneas -->
                        <polyline points="100,250 200,200 300,150 400,280 500,220 600,120 700,100" 
                                  fill="none" stroke="#3498db" stroke-width="4"/>
                        
                        <!-- Puntos de datos -->
                        <circle cx="100" cy="250" r="6" fill="#3498db"/>
                        <circle cx="200" cy="200" r="6" fill="#3498db"/>
                        <circle cx="300" cy="150" r="6" fill="#3498db"/>
                        <circle cx="400" cy="280" r="6" fill="#3498db"/>
                        <circle cx="500" cy="220" r="6" fill="#3498db"/>
                        <circle cx="600" cy="120" r="6" fill="#3498db"/>
                        <circle cx="700" cy="100" r="6" fill="#3498db"/>
                        
                        <!-- Leyenda -->
                        <rect x="600" y="50" width="180" height="80" fill="white" stroke="#ddd" stroke-width="1" rx="5"/>
                        <text x="620" y="75" font-family="Arial" font-size="16" fill="#2c3e50">Leyenda:</text>
                        <line x1="620" y1="85" x2="650" y2="85" stroke="#3498db" stroke-width="3"/>
                        <text x="660" y="90" font-family="Arial" font-size="14" fill="#2c3e50">Ventas 2023</text>
                        <circle cx="620" cy="105" r="6" fill="#3498db"/>
                        <text x="660" y="110" font-family="Arial" font-size="14" fill="#2c3e50">Puntos de datos</text>
                    </svg>
                </div>
            </div>
            
            <div class="current-zoom">
                Nivel de zoom actual: <span id="currentZoomLevel">100%</span>
            </div>
            
            <div class="info-box">
                <p><strong>Nota:</strong> El zoom se aplica solo al SVG mediante la propiedad CSS <code>transform: scale()</code>. El resto de la página (texto, controles, layout) permanece inalterado.</p>
            </div>
        </div>
        
        <div class="controls">
            <h2>Controles de Zoom</h2>
            
            <div class="control-group">
                <p>Ajusta el nivel de zoom solo para el SVG:</p>
                
                <div class="zoom-controls">
                    <button id="zoomIn">Acercar (+)</button>
                    <button id="zoomOut">Alejar (-)</button>
                    <button id="resetZoom">Reiniciar</button>
                </div>
                
                <div class="slider-container">
                    <input type="range" id="zoomSlider" min="10" max="300" value="100" step="10">
                    <div class="zoom-level">
                        <span id="zoomValue">100%</span>
                    </div>
                </div>
            </div>
            
            <div class="instructions">
                <h3>Instrucciones:</h3>
                <ul>
                    <li>Usa los botones para acercar/alejar el SVG</li>
                    <li>Utiliza el deslizador para un control más preciso</li>
                    <li>Haz clic en "Reiniciar" para volver al zoom original</li>
                    <li>El zoom solo afecta al SVG, no al resto de la página</li>
                </ul>
            </div>
            
            <div class="info-box">
                <p><strong>Método utilizado:</strong> Aplicamos <code>transform: scale(valor)</code> al contenedor del SVG mediante JavaScript, manteniendo las coordenadas originales del SVG intactas.</p>
            </div>
        </div>
    </div>
    
    <footer>
        <p>Ejemplo de zoom selectivo en SVG | Programación Frontend</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Elementos del DOM
            const svgWrapper = document.getElementById('svgWrapper');
            const zoomInBtn = document.getElementById('zoomIn');
            const zoomOutBtn = document.getElementById('zoomOut');
            const resetZoomBtn = document.getElementById('resetZoom');
            const zoomSlider = document.getElementById('zoomSlider');
            const zoomValue = document.getElementById('zoomValue');
            const currentZoomLevel = document.getElementById('currentZoomLevel');
            
            // Variables para el control del zoom
            let currentScale = 1;
            const minScale = 0.1;
            const maxScale = 3.0;
            const scaleStep = 0.1;
            
            // Función para aplicar el zoom
            function applyZoom(scale) {
                // Limitar el zoom entre los valores mínimo y máximo
                scale = Math.max(minScale, Math.min(maxScale, scale));
                currentScale = scale;
                
                // Aplicar la transformación de escala al contenedor del SVG
                svgWrapper.style.transform = `scale(${scale})`;
                svgWrapper.style.transformOrigin = 'top left';
                
                // Actualizar los indicadores de zoom
                const percentage = Math.round(scale * 100);
                zoomValue.textContent = `${percentage}%`;
                currentZoomLevel.textContent = `${percentage}%`;
                zoomSlider.value = percentage;
            }
            
            // Event listeners para los botones
            zoomInBtn.addEventListener('click', function() {
                applyZoom(currentScale + scaleStep);
            });
            
            zoomOutBtn.addEventListener('click', function() {
                applyZoom(currentScale - scaleStep);
            });
            
            resetZoomBtn.addEventListener('click', function() {
                applyZoom(1.0);
            });
            
            // Event listener para el deslizador
            zoomSlider.addEventListener('input', function() {
                const sliderValue = parseInt(this.value);
                const scaleValue = sliderValue / 100;
                applyZoom(scaleValue);
            });
            
            // Event listener para la rueda del ratón sobre el SVG
            svgWrapper.addEventListener('wheel', function(e) {
                // Prevenir el zoom de la página completa
                e.preventDefault();
                
                // Determinar dirección del zoom
                if (e.deltaY < 0) {
                    // Rueda hacia arriba - acercar
                    applyZoom(currentScale + scaleStep/2);
                } else {
                    // Rueda hacia abajo - alejar
                    applyZoom(currentScale - scaleStep/2);
                }
            }, { passive: false });
            
            // Inicializar con el zoom al 100%
            applyZoom(1.0);
        });
    </script>
</body>
</html>