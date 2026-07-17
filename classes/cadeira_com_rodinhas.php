<?php
class CadeiraComRodinhas extends Cadeira {
    private Data $ultimaManutencao;
    
    public function __construct(Cor $cor, Data $ultimaManutencao) {
        parent::__construct($cor);
        $this->ultimaManutencao = $ultimaManutencao;
    }

    public function getUltimaManutencao(): Data {
        return $this->ultimaManutencao;
    }

    public function setUltimaManutencao(int $dia, int $mes, int $ano): void {
        $this->ultimaManutencao->setDia($dia);
        $this->ultimaManutencao->setMes($mes);
        $this->ultimaManutencao->setAno($ano);
    }

    public function __toString(): string {
        if ($this->getAluno() == null)
            return "Cadeira com rodinhas disponível de cor {$this->getCor()}";
        else
            return "Aluno {$this->getAluno()->getNome()} está sentado na cadeira com rodinhas de cor {$this->getCor()}";
    }
}