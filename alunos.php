<?php
session_start();
if (!isset($_SESSION["logado"]) || $_SESSION["tipo"] != "admin") {
    header("Location: login.php");
    exit;
}

// Inclui o arquivo de conexão com o banco de dados
include 'db/conn.php';

$query = "SELECT id, nome, foto_perfil FROM alunos ORDER BY nome ASC";
$result = $conn->query($query) or die("Erro na consulta: " . $conn->error);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Alunos - Equoterapia Esperança Passo a Passo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ===== ESTILOS GERAIS ===== */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            margin: 0;
            padding: 0;
            color: #333;
        }
        
        main {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        
        /* ===== TÍTULO CENTRALIZADO ===== */
        .page-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid #3498db;
            position: relative;
        }
        
        .page-header h2 {
            color: #2c3e50;
            font-size: 2.2rem;
            margin: 0;
            padding: 0;
            display: inline-block;
        }
        
        .page-header h2:after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, #3498db, #2c3e50);
            border-radius: 3px;
        }
        
        /* ===== CONTAINER DE ALUNOS ===== */
        .alunos-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            padding: 20px;
        }

        .aluno-card {
            background: linear-gradient(145deg, #ffffff, #f1f8ff);
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            width: 200px;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .aluno-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #3498db, #2c3e50);
        }

        .aluno-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .aluno-foto {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #3498db;
            margin-bottom: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .aluno-card:hover .aluno-foto {
            border-color: #2c3e50;
            transform: scale(1.05);
        }

        .aluno-nome-btn {
            background: linear-gradient(90deg, #3498db, #2c3e50);
            color: #fff;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            display: block;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
        }

        .aluno-nome-btn:hover {
            background: linear-gradient(90deg, #2c3e50, #3498db);
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        }

        .nenhum-aluno {
            text-align: center;
            color: #7f8c8d;
            margin-top: 50px;
            font-size: 1.2rem;
        }
        
        /* ===== BOTÃO VOLTAR ===== */
        .voltar {
            display: inline-flex;
            align-items: center;
            margin: 30px auto;
            padding: 12px 25px;
            background: linear-gradient(90deg, #3498db, #2c3e50);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .voltar:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
            background: linear-gradient(90deg, #2c3e50, #3498db);
        }
        
        .btn-container {
            text-align: center;
            margin-top: 20px;
        }
        
        /* ===== RESPONSIVIDADE ===== */
        @media (max-width: 768px) {
            .page-header h2 {
                font-size: 1.8rem;
            }
            
            .alunos-container {
                gap: 15px;
                padding: 10px;
            }
            
            .aluno-card {
                width: 160px;
                padding: 15px;
            }
            
            .aluno-foto {
                width: 100px;
                height: 100px;
            }
        }
        
        @media (max-width: 480px) {
            .page-header h2 {
                font-size: 1.5rem;
            }
            
            .alunos-container {
                gap: 10px;
            }
            
            .aluno-card {
                width: 140px;
                padding: 12px;
            }
            
            .aluno-foto {
                width: 80px;
                height: 80px;
            }
            
            .aluno-nome-btn {
                font-size: 0.9rem;
                padding: 8px 10px;
            }
        }
    </style>
</head>
<body>
<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main>
    <div class="page-header">
        <h2>Lista de Alunos Cadastrados</h2>
    </div>
    
    <div class="alunos-container">
        <?php
        if ($result->num_rows > 0) {
            // Exibe os dados de cada aluno em um loop
            while($aluno = $result->fetch_assoc()) {
                ?>
                <div class="aluno-card">
                    <img src="<?php echo htmlspecialchars($aluno['foto_perfil']); ?>" alt="Foto de <?php echo htmlspecialchars($aluno['nome']); ?>" class="aluno-foto">
                    
                    <a href="perfil_aluno.php?id=<?php echo $aluno['id']; ?>" class="aluno-nome-btn">
                        <?php echo htmlspecialchars($aluno['nome']); ?>
                    </a>
                </div>
                <?php
            }
        } else {
            // Mensagem se não houver alunos
            echo '<p class="nenhum-aluno">Nenhum aluno cadastrado.</p>';
        }
        ?>
    </div>
    
    <div class="btn-container">
        <a href="dashboard.php" class="voltar">
            <i class="fas fa-arrow-left" style="margin-right: 8px;"></i> Voltar ao Dashboard
        </a>
    </div>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>
<?php
// Fecha a conexão com o banco de dados
$conn->close();
?>