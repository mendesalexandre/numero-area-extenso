<?php

declare(strict_types=1);

namespace NumeroAreaExtenso;

enum TipoAlqueire: string
{
  case Paulista = 'paulista';
  case Mineiro = 'mineiro';
  case Goiano = 'goiano';
  case Baiano = 'baiano';
  case DoNorte = 'do-norte';
}
