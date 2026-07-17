<?php
class Cor {
    private int $r;
    private int $g;
    private int $b;

    public function __construct(int $r, int $g, int $b) {
        $this->r = $r;
        $this->g = $g;
        $this->b = $b;
    }

    public function getR(): int {
        return $this->r;
    }

    public function setR(int $r): void {
        $this->r = $r;
    }

    public function getG(): int {
        return $this->g;
    }

    public function setG(int $g): void {
        $this->g = $g;
    }

    public function getB(): int {
        return $this->b;
    }

    public function setB(int $b): void {
        $this->b = $b;
    }

    public function __toString(): string {
        return "R: {$this->r}, G: {$this->g}, B:{$this->b}";
    }
}