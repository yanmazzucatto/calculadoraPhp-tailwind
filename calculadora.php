<?php
$resultado = '';
$erro = '';

if ($_POST) {
    $numero1 = $_POST['numero1'] ?? '';
    $numero2 = $_POST['numero2'] ?? '';
    $operacao = $_POST['operacao'] ?? '';
    
    // Validação dos números
    if (!is_numeric($numero1) || !is_numeric($numero2)) {
        $erro = 'Por favor, insira números válidos.';
    } else {
        $num1 = floatval($numero1);
        $num2 = floatval($numero2);
        
        switch ($operacao) {
            case 'soma':
                $resultado = $num1 + $num2;
                break;
            case 'subtracao':
                $resultado = $num1 - $num2;
                break;
            case 'multiplicacao':
                $resultado = $num1 * $num2;
                break;
            case 'divisao':
                if ($num2 == 0) {
                    $erro = 'Erro: Divisão por zero não é permitida.';
                } else {
                    $resultado = $num1 / $num2;
                }
                break;
            default:
                $erro = 'Operação inválida.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora PHP com Tailwind</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'bounce-in': 'bounceIn 0.6s ease-out',
                        'fade-in': 'fadeIn 0.5s ease-in'
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-600 via-blue-600 to-indigo-700 flex items-center justify-center p-4">
    <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl shadow-2xl p-8 w-full max-w-md animate-bounce-in">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="text-6xl mb-4">🧮</div>
            <h1 class="text-3xl font-bold text-white mb-2">Calculadora</h1>
            <p class="text-white/70">Desenvolvida com PHP & Tailwind CSS</p>
        </div>
        
        <!-- Form -->
        <form method="POST" class="space-y-6">
            <!-- Primeiro Número -->
            <div class="space-y-2">
                <label for="numero1" class="block text-sm font-semibold text-white/90">
                    Primeiro Número
                </label>
                <input 
                    type="number" 
                    id="numero1" 
                    name="numero1" 
                    step="any" 
                    value="<?php echo htmlspecialchars($_POST['numero1'] ?? ''); ?>"
                    required
                    placeholder="Digite o primeiro número"
                    class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition-all duration-300 backdrop-blur-sm hover:bg-white/30"
                >
            </div>

            <!-- Operação -->
            <div class="space-y-2">
                <label for="operacao" class="block text-sm font-semibold text-white/90">
                    Operação
                </label>
                <select 
                    id="operacao" 
                    name="operacao" 
                    required
                    class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition-all duration-300 backdrop-blur-sm hover:bg-white/30 cursor-pointer"
                >
                    <option value="" class="bg-gray-800 text-white">Selecione uma operação</option>
                    <option value="soma" class="bg-gray-800 text-white" <?php echo (($_POST['operacao'] ?? '') == 'soma') ? 'selected' : ''; ?>>➕ Adição (+)</option>
                    <option value="subtracao" class="bg-gray-800 text-white" <?php echo (($_POST['operacao'] ?? '') == 'subtracao') ? 'selected' : ''; ?>>➖ Subtração (-)</option>
                    <option value="multiplicacao" class="bg-gray-800 text-white" <?php echo (($_POST['operacao'] ?? '') == 'multiplicacao') ? 'selected' : ''; ?>>✖️ Multiplicação (×)</option>
                    <option value="divisao" class="bg-gray-800 text-white" <?php echo (($_POST['operacao'] ?? '') == 'divisao') ? 'selected' : ''; ?>>➗ Divisão (÷)</option>
                </select>
            </div>

            <!-- Segundo Número -->
            <div class="space-y-2">
                <label for="numero2" class="block text-sm font-semibold text-white/90">
                    Segundo Número
                </label>
                <input 
                    type="number" 
                    id="numero2" 
                    name="numero2" 
                    step="any" 
                    value="<?php echo htmlspecialchars($_POST['numero2'] ?? ''); ?>"
                    required
                    placeholder="Digite o segundo número"
                    class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition-all duration-300 backdrop-blur-sm hover:bg-white/30"
                >
            </div>

            <!-- Botão Calcular -->
            <button 
                type="submit" 
                class="w-full bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white font-bold py-4 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-blue-400/50 active:scale-95"
            >
                <span class="flex items-center justify-center space-x-2">
                    <span>🚀</span>
                    <span class="text-lg tracking-wide">CALCULAR</span>
                </span>
            </button>
            
            <!-- Botão Limpar -->
            <?php if ($_POST): ?>
                <button 
                    type="button" 
                    onclick="window.location.href=window.location.pathname"
                    class="w-full bg-gray-500/50 hover:bg-gray-500/70 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-gray-400/50 backdrop-blur-sm border border-white/20"
                >
                    🔄 Limpar Calculadora
                </button>
            <?php endif; ?>
        </form>

        <!-- Resultado -->
        <?php if ($erro): ?>
            <div class="mt-6 p-6 bg-red-500/20 border border-red-400/30 rounded-xl backdrop-blur-sm animate-fade-in hover:bg-red-500/30 transition-all duration-300 cursor-pointer transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-red-400/50" tabindex="0" role="alert">
                <div class="flex items-center space-x-3">
                    <div class="text-2xl animate-bounce">❌</div>
                    <div>
                        <h3 class="text-lg font-bold text-red-200">Erro</h3>
                        <p class="text-red-100"><?php echo htmlspecialchars($erro); ?></p>
                    </div>
                </div>
            </div>
        <?php elseif ($resultado !== '' && $_POST): ?>
            <div class="mt-6 p-6 bg-gradient-to-r from-green-500/20 via-blue-500/20 to-purple-500/20 border border-green-400/50 rounded-xl backdrop-blur-sm animate-fade-in hover:from-green-500/30 hover:via-blue-500/30 hover:to-purple-500/30 transition-all duration-500 cursor-pointer transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-green-400/50 shadow-lg hover:shadow-2xl hover:shadow-green-500/25" 
                 tabindex="0" 
                 role="button" 
                 onclick="this.classList.add('animate-pulse'); setTimeout(() => this.classList.remove('animate-pulse'), 1000)">
                <div class="text-center">
                    <div class="text-4xl mb-3 animate-bounce">🎯</div>
                    <h3 class="text-xl font-bold text-transparent bg-gradient-to-r from-green-300 via-blue-300 to-purple-300 bg-clip-text mb-4 tracking-wide">
                        RESULTADO
                    </h3>
                    <div class="relative">
                        <!-- Efeito de brilho atrás do número -->
                        <div class="absolute inset-0 bg-gradient-to-r from-yellow-400/20 to-orange-400/20 rounded-lg blur-md"></div>
                        <!-- Número do resultado -->
                        <div class="relative text-5xl font-black text-transparent bg-gradient-to-r from-yellow-300 via-orange-400 to-red-400 bg-clip-text drop-shadow-lg animate-pulse">
                            <?php 
                            if (is_numeric($resultado)) {
                                echo (floor($resultado) == $resultado) ? number_format($resultado, 0, ',', '.') : number_format($resultado, 2, ',', '.');
                            }
                            ?>
                        </div>
                    </div>
                    <!-- Badge decorativo -->
                    <div class="mt-4 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gradient-to-r from-green-600/30 to-blue-600/30 text-green-200 border border-green-400/30">
                        ✅ Cálculo realizado com sucesso
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Footer -->
        <div class="mt-8 text-center">
            <p class="text-white/50 text-sm">
                Feito com ❤️ usando PHP & Tailwind CSS
            </p>
        </div>
    </div>

    <!-- JavaScript para efeitos adicionais -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Adiciona efeito hover nos inputs
            const inputs = document.querySelectorAll('input, select');
            
            inputs.forEach(input => {
                input.addEventListener('mouseenter', function() {
                    this.classList.add('scale-105');
                });
                
                input.addEventListener('mouseleave', function() {
                    this.classList.remove('scale-105');
                });
                
                input.addEventListener('focus', function() {
                    this.classList.add('transform', 'scale-105');
                });
                
                input.addEventListener('blur', function() {
                    this.classList.remove('transform', 'scale-105');
                });
            });

            // Efeito de digitação nos números
            const numberInputs = document.querySelectorAll('input[type="number"]');
            numberInputs.forEach(input => {
                input.addEventListener('input', function() {
                    if (this.value) {
                        this.classList.add('ring-2', 'ring-green-400');
                    } else {
                        this.classList.remove('ring-2', 'ring-green-400');
                    }
                });
            });

            // Auto-focus no resultado quando aparecer
            const resultContainer = document.querySelector('[role="button"]');
            if (resultContainer) {
                setTimeout(() => {
                    resultContainer.focus();
                    resultContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 300);
            }

            // Focus no erro se houver
            const errorContainer = document.querySelector('[role="alert"]');
            if (errorContainer) {
                setTimeout(() => {
                    errorContainer.focus();
                    errorContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 300);
            }

            // Efeito especial ao clicar no resultado
            if (resultContainer) {
                resultContainer.addEventListener('click', function() {
                    this.classList.add('animate-ping');
                    setTimeout(() => {
                        this.classList.remove('animate-ping');
                    }, 1000);
                });
            }
        });
    </script>
</body>
</html>