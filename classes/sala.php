<?php
class Sala {
    private string $nome;
    private array $cadeiras;

    public function __construct(string $nome, array $cadeiras) {
        $this->nome = $nome;
        $this->cadeiras = $cadeiras;
    }

    public function getNome(): string {
        return $this->nome;
    }

    public function setNome(string $nome): void {
        $this->nome = $nome;
    }

    public function getCadeiras(): array {
        return $this->cadeiras;
    }

    public function setCadeiras(array $cadeiras) {
        $this->cadeiras = $cadeiras;
    }

    public function addCadeira(Cadeira $cadeira): void {
        $this->cadeiras[] = $cadeira;
    }

    public function deleteCadeira(int $index): void {
        array_splice($this->cadeiras, $index, 1);
    }

    public function cadeirasComMesaDisponiveis(): int {
        $counter = 0;
        foreach($this->cadeiras as $c) {
            if ($c instanceof CadeiraComMesa && $c->getAluno() == null)
                $counter++;
        }
        return $counter;
    }
    
    public function cadeirasComRodinhasDisponiveis(): int {
        $counter = 0;
        foreach($this->cadeiras as $c) {
            if ($c instanceof CadeiraComRodinhas && $c->getAluno() == null)
                $counter++;
        }
        return $counter;
    }

    public function entraAluno(Aluno $aluno, string $tipo): ?Cadeira {
        if ($tipo == "mesa") {
            foreach ($this->cadeiras as $c) {
                if ($c instanceof CadeiraComMesa && $c->getAluno() == null) {
                    $c->setAluno($aluno);
                    return $c;
                }
            }
            foreach ($this->cadeiras as $c) {
                if ($c instanceof CadeiraComRodinhas && $c->getAluno() == null) {
                    $c->setAluno($aluno);
                    return $c;
                }
            }
        }
        if ($tipo == "rodinha") {
            foreach ($this->cadeiras as $c) {
                if ($c instanceof CadeiraComRodinhas && $c->getAluno() == null) {
                    $c->setAluno($aluno);
                    return $c;
                }
            }
            foreach ($this->cadeiras as $c) {
                if ($c instanceof CadeiraComMesa && $c->getAluno() == null) {
                    $c->setAluno($aluno);
                    return $c;
                }
            }
        }
        return null;
    }

    public function __toString(): string {
        $count = count($this->cadeiras);
        return "Sala {$this->nome}, número de cadeiras {$count}";
    }
}