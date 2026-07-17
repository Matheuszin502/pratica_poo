<?php
class Cadeira {
    private Cor $cor;
    private ?Aluno $aluno;

    public function __construct(Cor $cor) {
        $this->cor = $cor;
        $this->aluno = null;
    }

    public function getCor(): Cor {
        return $this->cor;
    }

    public function setCor(Cor $cor): void {
        $this->cor = $cor;
    }

    public function getAluno(): ?Aluno {
        return $this->aluno;
    }

    public function setAluno(Aluno $aluno): void {
        $this->aluno = $aluno;
    }

    public function __toString(): string {
        if ($this->getAluno() == null)
            return "Cadeira disponível de cor {$this->getCor()}";
        else
            return "Aluno {$this->aluno->getNome()} está sentado na cadeira de cor {$this->cor}";
    }
}