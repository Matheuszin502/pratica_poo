<?php
class CadeiraComMesa extends Cadeira {
    private float $largura;
    private float $profundidade;

    public function __construct(Cor $cor, float $largura, float $profundidade) {
        parent::__construct($cor);
        $this->largura = $largura;
        $this->profundidade = $profundidade;
    }

    public function getLargura(): float {
        return $this->largura;
    }

    public function setLargura(float $largura): void {
        $this->largura = $largura;
    }

    public function getProfundidade(): float {
        return $this->profundidade;
    }

    public function setProfundidade(float $profundidade): void {
        $this->profundidade = $profundidade;
    }

    public function __toString(): string {
        if ($this->getAluno() == null)
            return "Cadeira com mesa disponível de cor {$this->getCor()}";
        else
            return "Aluno {$this->getAluno()->getNome()} está sentado na cadeira com mesa de cor {$this->getCor()}";
    }
}