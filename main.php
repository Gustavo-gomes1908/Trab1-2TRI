<?php

// ============================================
// EXERCÍCIO 01 - Enquete Sistema Operacional
// ============================================

class Voto {
    private int $codigo;
    private string $nome;
    private int $quantidade;

    public function __construct(int $codigo, string $nome) {
        $this->codigo = $codigo;
        $this->nome = $nome;
        $this->quantidade = 0;
    }

    public function getCodigo(): int { return $this->codigo; }
    public function getNome(): string { return $this->nome; }
    public function getQuantidade(): int { return $this->quantidade; }
    public function incrementar(): void { $this->quantidade++; }
}

class Enquete {
    private array $opcoes;
    private int $totalVotos;

    public function __construct() {
        $this->opcoes = [
            1 => new Voto(1, "Windows Server"),
            2 => new Voto(2, "Unix"),
            3 => new Voto(3, "Linux"),
            4 => new Voto(4, "Netware"),
            5 => new Voto(5, "Mac OS"),
            6 => new Voto(6, "Outro")
        ];
        $this->totalVotos = 0;
    }

    public function registrarVoto(int $codigo): bool {
        if ($codigo === 0) return false;
        if (isset($this->opcoes[$codigo])) {
            $this->opcoes[$codigo]->incrementar();
            $this->totalVotos++;
            return true;
        }
        return true; // Voto inválido, mas continua
    }

    public function exibirResultado(): void {
        echo "\nSistema Operacional     Votos   %\n";
        echo "-------------------     -----   ---\n";

        $vencedor = $this->opcoes[1];

        foreach ($this->opcoes as $voto) {
            $percentual = ($this->totalVotos > 0) ? round($voto->getQuantidade() * 100 / $this->totalVotos) : 0;
            printf("%-20s   %-5d  %d%%\n", $voto->getNome(), $voto->getQuantidade(), $percentual);

            if ($voto->getQuantidade() > $vencedor->getQuantidade()) {
                $vencedor = $voto;
            }
        }

        echo "-------------------     -----\n";
        printf("Total                      %d\n\n", $this->totalVotos);

        $percentualVencedor = ($this->totalVotos > 0) ? round($vencedor->getQuantidade() * 100 / $this->totalVotos) : 0;
        printf("O Sistema Operacional mais votado foi o %s, com %d votos, correspondendo a %d%% dos votos.\n",
               $vencedor->getNome(), $vencedor->getQuantidade(), $percentualVencedor);
    }
}

// ============================================
// EXERCÍCIO 02 - Abono Salarial
// ============================================

class Funcionario {
    private float $salario;
    private float $abono;

    public function __construct(float $salario) {
        $this->salario = $salario;
        $this->abono = $this->calcularAbono();
    }

    private function calcularAbono(): float {
        $valor = $this->salario * 0.20;
        return ($valor < 100) ? 100 : $valor;
    }

    public function getSalario(): float { return $this->salario; }
    public function getAbono(): float { return $this->abono; }
}

class FolhaPagamento {
    private array $funcionarios;

    public function __construct() {
        $this->funcionarios = [];
    }

    public function adicionarFuncionario(float $salario): void {
        if ($salario > 0) {
            $this->funcionarios[] = new Funcionario($salario);
        }
    }

    public function exibirRelatorio(): void {
        echo "\nSalário - Abono\n";
        foreach ($this->funcionarios as $func) {
            printf("R$ %.2f - R$ %.2f\n", $func->getSalario(), $func->getAbono());
        }

        $totalFuncionarios = count($this->funcionarios);
        $totalGasto = 0;
        $qtdMinimo = 0;
        $maiorAbono = 0;

        foreach ($this->funcionarios as $func) {
            $totalGasto += $func->getAbono();
            if ($func->getAbono() == 100) $qtdMinimo++;
            if ($func->getAbono() > $maiorAbono) $maiorAbono = $func->getAbono();
        }

        printf("\nForam processados %d colaboradores\n", $totalFuncionarios);
        printf("Total gasto com abonos: R$ %.2f\n", $totalGasto);
        printf("Valor mínimo pago a %d colaboradores\n", $qtdMinimo);
        printf("Maior valor de abono pago: R$ %.2f\n", $maiorAbono);
    }
}

// ============================================
// EXERCÍCIO 03 - Consumo de Combustível
// ============================================

class Veiculo {
    private string $nome;
    private float $kmPorLitro;

    public function __construct(string $nome, float $kmPorLitro) {
        $this->nome = $nome;
        $this->kmPorLitro = $kmPorLitro;
    }

    public function getNome(): string { return $this->nome; }
    public function getKmPorLitro(): float { return $this->kmPorLitro; }

    public function calcularLitrosPara1000km(): float {
        return 1000 / $this->kmPorLitro;
    }

    public function calcularCustoPara1000km(float $precoLitro): float {
        return $this->calcularLitrosPara1000km() * $precoLitro;
    }
}

class Frota {
    private array $veiculos;
    private float $precoGasolina;

    public function __construct(float $precoGasolina) {
        $this->veiculos = [];
        $this->precoGasolina = $precoGasolina;
    }

    public function adicionarVeiculo(string $nome, float $kmPorLitro): void {
        $this->veiculos[] = new Veiculo($nome, $kmPorLitro);
    }

    public function getVeiculoMaisEconomico(): Veiculo {
        $maisEconomico = $this->veiculos[0];
        foreach ($this->veiculos as $veiculo) {
            if ($veiculo->getKmPorLitro() > $maisEconomico->getKmPorLitro()) {
                $maisEconomico = $veiculo;
            }
        }
        return $maisEconomico;
    }

    public function exibirRelatorio(): void {
        echo "\nRelatório Final\n";
        foreach ($this->veiculos as $i => $veiculo) {
            $litros = $veiculo->calcularLitrosPara1000km();
            $custo = $veiculo->calcularCustoPara1000km($this->precoGasolina);
            printf("%d - %s - %.1f - %.1f litros - R$ %.2f\n", 
                   $i + 1, $veiculo->getNome(), $veiculo->getKmPorLitro(), $litros, $custo);
        }

        $maisEconomico = $this->getVeiculoMaisEconomico();
        printf("O menor consumo é do %s.\n", $maisEconomico->getNome());
    }
}

// ============================================
// EXERCÍCIO 04 - Levantamento de Mouses
// ============================================

class Defeito {
    private int $codigo;
    private string $descricao;
    private int $quantidade;

    public function __construct(int $codigo, string $descricao) {
        $this->codigo = $codigo;
        $this->descricao = $descricao;
        $this->quantidade = 0;
    }

    public function getCodigo(): int { return $this->codigo; }
    public function getDescricao(): string { return $this->descricao; }
    public function getQuantidade(): int { return $this->quantidade; }
    public function incrementar(): void { $this->quantidade++; }
}

class LevantamentoMouses {
    private array $defeitos;
    private int $totalMouses;

    public function __construct() {
        $this->defeitos = [
            1 => new Defeito(1, "necessita da esfera"),
            2 => new Defeito(2, "necessita de limpeza"),
            3 => new Defeito(3, "necessita troca do cabo ou conector"),
            4 => new Defeito(4, "quebrado ou inutilizado")
        ];
        $this->totalMouses = 0;
    }

    public function registrarDefeito(int $codigo): bool {
        if ($codigo === 0) return false;
        if (isset($this->defeitos[$codigo])) {
            $this->defeitos[$codigo]->incrementar();
            $this->totalMouses++;
            return true;
        }
        return true;
    }

    public function exibirRelatorio(): void {
        printf("\nQuantidade de mouses testados: %d\n", $this->totalMouses);
        echo "\nSituação\t\t\t\t\t\tQuantidade\tPercentual\n";

        foreach ($this->defeitos as $defeito) {
            $percentual = ($this->totalMouses > 0) ? round($defeito->getQuantidade() * 100 / $this->totalMouses) : 0;
            printf("%d- %s\t\t\t%d\t\t%d%%\n", 
                   $defeito->getCodigo(), $defeito->getDescricao(), $defeito->getQuantidade(), $percentual);
        }
    }
}

// ============================================
// FUNÇÃO PRINCIPAL - MENU INTERATIVO
// ============================================

function exibirMenu() {
    echo "\n========================================\n";
    echo "       SISTEMA DE PESQUISAS\n";
    echo "========================================\n";
    echo "1 - Exercício 01: Enquete SO Servidores\n";
    echo "2 - Exercício 02: Abono Salarial\n";
    echo "3 - Exercício 03: Consumo de Combustível\n";
    echo "4 - Exercício 04: Levantamento de Mouses\n";
    echo "0 - Sair\n";
    echo "========================================\n";
    echo "Escolha uma opção: ";
}

function executarExercicio01() {
    echo "\n========================================\n";
    echo "  PESQUISA: MELHOR SO PARA SERVIDORES\n";
    echo "========================================\n";
    echo "1 - Windows Server\n";
    echo "2 - Unix\n";
    echo "3 - Linux\n";
    echo "4 - Netware\n";
    echo "5 - Mac OS\n";
    echo "6 - Outro\n";
    echo "0 - Finalizar pesquisa\n";
    echo "========================================\n";

    $enquete = new Enquete();

    while (true) {
        echo "Voto: ";
        $voto = trim(fgets(STDIN));
        if (!is_numeric($voto)) {
            echo "Digite um número válido!\n";
            continue;
        }
        $voto = (int)$voto;
        if ($voto === 0) break;
        if ($voto < 1 || $voto > 6) {
            echo "Voto inválido! Digite um número entre 1 e 6.\n";
            continue;
        }
        $enquete->registrarVoto($voto);
    }

    $enquete->exibirResultado();
}

function executarExercicio02() {
    echo "\n========================================\n";
    echo "     PROJEÇÃO DE GASTOS COM ABONO\n";
    echo "========================================\n";

    $folha = new FolhaPagamento();

    while (true) {
        echo "Salário: ";
        $salario = trim(fgets(STDIN));
        if (!is_numeric($salario)) {
            echo "Digite um valor numérico válido!\n";
            continue;
        }
        $salario = (float)$salario;
        if ($salario == 0) break;
        if ($salario < 0) {
            echo "Salário não pode ser negativo!\n";
            continue;
        }
        $folha->adicionarFuncionario($salario);
    }

    $folha->exibirRelatorio();
}

function executarExercicio03() {
    echo "\n========================================\n";
    echo "  COMPARATIVO DE CONSUMO COMBUSTÍVEL\n";
    echo "========================================\n";

    $frota = new Frota(2.25);

    for ($i = 1; $i <= 5; $i++) {
        echo "Veículo $i\n";
        echo "Nome: ";
        $nome = trim(fgets(STDIN));
        echo "Km por litro: ";
        $kmPorLitro = trim(fgets(STDIN));
        while (!is_numeric($kmPorLitro) || $kmPorLitro <= 0) {
            echo "Digite um valor válido (maior que 0): ";
            $kmPorLitro = trim(fgets(STDIN));
        }
        $frota->adicionarVeiculo($nome, (float)$kmPorLitro);
    }

    $frota->exibirRelatorio();
}

function executarExercicio04() {
    echo "\n========================================\n";
    echo "     LEVANTAMENTO DE MOUSES\n";
    echo "========================================\n";
    echo "1 - necessita da esfera\n";
    echo "2 - necessita de limpeza\n";
    echo "3 - necessita troca do cabo ou conector\n";
    echo "4 - quebrado ou inutilizado\n";
    echo "0 - Finalizar levantamento\n";
    echo "========================================\n";

    $levantamento = new LevantamentoMouses();

    while (true) {
        echo "Tipo de defeito: ";
        $defeito = trim(fgets(STDIN));
        if (!is_numeric($defeito)) {
            echo "Digite um número válido!\n";
            continue;
        }
        $defeito = (int)$defeito;
        if ($defeito === 0) break;
        if ($defeito < 1 || $defeito > 4) {
            echo "Código inválido! Digite 1, 2, 3, 4 ou 0 para sair.\n";
            continue;
        }
        $levantamento->registrarDefeito($defeito);
    }

    $levantamento->exibirRelatorio();
}

// ============================================
// PROGRAMA PRINCIPAL
// ============================================

do {
    exibirMenu();
    $opcao = trim(fgets(STDIN));

    switch ($opcao) {
        case '1':
            executarExercicio01();
            break;
        case '2':
            executarExercicio02();
            break;
        case '3':
            executarExercicio03();
            break;
        case '4':
            executarExercicio04();
            break;
        case '0':
            echo "\nPrograma encerrado. Obrigado!\n";
            break;
        default:
            echo "\nOpção inválida! Tente novamente.\n";
    }

    if ($opcao != '0') {
        echo "\nPressione Enter para continuar...";
        fgets(STDIN);
    }

} while ($opcao != '0');

?>