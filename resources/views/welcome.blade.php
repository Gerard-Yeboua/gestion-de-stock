<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Stock - Bienvenue</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            width: 100%;
        }

        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 40px;
            text-align: center;
        }

        .header h1 {
            font-size: 3rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .content {
            padding: 60px 40px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .feature {
            text-align: center;
            padding: 30px;
            border-radius: 15px;
            background: #f8f9fa;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .feature h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 1.3rem;
        }

        .feature p {
            color: #6c757d;
            line-height: 1.6;
        }

        .buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
        }

        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-secondary:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }

        .footer {
            text-align: center;
            padding: 30px;
            background: #f8f9fa;
            color: #6c757d;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #d4edda;
            color: #155724;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .status-dot {
            width: 12px;
            height: 12px;
            background: #28a745;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }

            .content {
                padding: 40px 20px;
            }

            .features {
                grid-template-columns: 1fr;
            }
        }

    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <h1>📦 Gestion de Stock</h1>
                <p>Solution complète pour la gestion de votre inventaire</p>
            </div>

            <div class="content">
                <div style="text-align: center;">
                    <div class="status">
                        <span class="status-dot"></span>
                        Système opérationnel
                    </div>
                </div>

                <div class="features">
                    <div class="feature">
                        <div class="feature-icon">📊</div>
                        <h3>Tableau de bord</h3>
                        <p>Visualisez vos statistiques en temps réel</p>
                    </div>

                    <div class="feature">
                        <div class="feature-icon">📦</div>
                        <h3>Gestion produits</h3>
                        <p>Gérez facilement votre catalogue</p>
                    </div>

                    <div class="feature">
                        <div class="feature-icon">⚠️</div>
                        <h3>Alertes automatiques</h3>
                        <p>Soyez notifié des stocks bas</p>
                    </div>

                    <div class="feature">
                        <div class="feature-icon">💰</div>
                        <h3>Ventes & Achats</h3>
                        <p>Suivez toutes vos transactions</p>
                    </div>

                    <div class="feature">
                        <div class="feature-icon">📈</div>
                        <h3>Rapports détaillés</h3>
                        <p>Analysez vos performances</p>
                    </div>

                    <div class="feature">
                        <div class="feature-icon">🔒</div>
                        <h3>Multi-utilisateurs</h3>
                        <p>3 rôles avec permissions</p>
                    </div>
                </div>

                <div class="buttons">
                    <a href="{{ route('login') }}" class="btn btn-primary">🔑 Se connecter</a>
                    @auth
                    @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">📊 Dashboard</a>
                    @elseif(auth()->user()->role === 'gestionnaire')
                    <a href="{{ route('gestionnaire.dashboard') }}" class="btn btn-secondary">📊 Dashboard</a>
                    @else
                    <a href="{{ route('caissier.dashboard') }}" class="btn btn-secondary">📊 Dashboard</a>
                    @endif
                    @else
                    <a href="{{ route('login') }}" class="btn btn-secondary">📊 Dashboard</a>
                    @endauth
                </div>
            </div>

            <div class="footer">
                <p><strong>Application de Gestion de Stock</strong></p>
                <p>Laravel {{ app()->version() }} • PHP {{ PHP_VERSION }}</p>
                <ard style="margin-top: 10px; opacity: 0.7;">Développé par Gerard's Innov</ard>
            </div>
        </div>
    </div>
</body>
</html>
