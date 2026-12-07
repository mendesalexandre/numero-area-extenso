<?php

declare(strict_types=1);

namespace NumeroAreaExtenso\Tests;

use PHPUnit\Framework\TestCase;
use NumeroAreaExtenso\TipoAlqueire;
use NumeroAreaExtenso\NumeroAreaPorExtenso;

/**
 * Testes para a classe NumeroAreaPorExtenso
 */
class NumeroAreaPorExtensoTest extends TestCase
{
  /**
   * Testa conversão de área completa com metros e centímetros quadrados
   */
  public function testConverteAreaCompleta(): void
  {
    // Teste com área que tem metros e centímetros
    $resultado = NumeroAreaPorExtenso::converteAreaCompleta('1207,35');
    $esperado = 'um mil, duzentos e sete metros quadrados, três mil e quinhentos centímetros quadrados';
    $this->assertEquals($esperado, $resultado);

    // Teste com área só com metros (sem centímetros)
    $resultado = NumeroAreaPorExtenso::converteAreaCompleta('360,00');
    $esperado = 'trezentos e sessenta metros quadrados';
    $this->assertEquals($esperado, $resultado);

    // Teste com área pequena
    $resultado = NumeroAreaPorExtenso::converteAreaCompleta('25,50');
    $esperado = 'vinte e cinco metros quadrados, cinco mil centímetros quadrados';
    $this->assertEquals($esperado, $resultado);
  }

  /**
   * Testa áreas com 3 casas decimais (memoriais de condomínio).
   * A 3ª/4ª casa é precisão de cm² (1 m² = 10.000 cm²).
   */
  public function testConverteAreaTresCasasDecimais(): void
  {
    // 0,620 m² = 6.200 cm²
    $this->assertEquals(
      'cento e onze metros quadrados, seis mil e duzentos centímetros quadrados',
      NumeroAreaPorExtenso::converteAreaCompleta('111,620')
    );
    // 0,220 m² = 2.200 cm²
    $this->assertEquals(
      'vinte e três metros quadrados, dois mil e duzentos centímetros quadrados',
      NumeroAreaPorExtenso::converteAreaCompleta('23,220')
    );
    // 0,285 m² = 2.850 cm² (3ª casa não-redonda)
    $this->assertEquals(
      'vinte e seis metros quadrados, dois mil, oitocentos e cinquenta centímetros quadrados',
      NumeroAreaPorExtenso::converteAreaCompleta('26,285')
    );
    // 4 casas: 0,6530 m² = 6.530 cm²
    $this->assertEquals(
      'vinte e oito metros quadrados, seis mil, quinhentos e trinta centímetros quadrados',
      NumeroAreaPorExtenso::converteAreaCompleta('28,653')
    );
  }

  /**
   * Testa conversão de área com formatação (pontos de milhares)
   */
  public function testConverteAreaComFormatacao(): void
  {
    $resultado = NumeroAreaPorExtenso::converteAreaCompleta('1.500,75');
    $esperado = 'um mil e quinhentos metros quadrados, sete mil e quinhentos centímetros quadrados';
    $this->assertEquals($esperado, $resultado);
  }

  /**
   * Testa conversão de números simples
   */
  public function testConverteNumero(): void
  {
    $this->assertSame('cento e vinte e três', NumeroAreaPorExtenso::converteNumero('123'));
    $this->assertSame('um metro quadrado', NumeroAreaPorExtenso::converteMetrosQuadrados('1'));
    $this->assertSame('dois centímetros quadrados', NumeroAreaPorExtenso::converteCentimetrosQuadrados('2'));
    // Números básicos
    $this->assertEquals('zero', NumeroAreaPorExtenso::converteNumero(0));
    $this->assertEquals('um', NumeroAreaPorExtenso::converteNumero(1));
    $this->assertEquals('quinze', NumeroAreaPorExtenso::converteNumero(15));
    $this->assertEquals('cem', NumeroAreaPorExtenso::converteNumero(100));
    $this->assertEquals('cento e vinte e três', NumeroAreaPorExtenso::converteNumero(123));

    // Números maiores ("um mil" intencional para documentos legais)
    $this->assertEquals('um mil', NumeroAreaPorExtenso::converteNumero(1000));
    $this->assertEquals('dois mil e quinhentos', NumeroAreaPorExtenso::converteNumero(2500));
    $this->assertEquals('um milhão', NumeroAreaPorExtenso::converteNumero(1000000));
  }

  /**
   * Testa conversão com palavra feminina
   */
  public function testConverteNumeroFeminino(): void
  {
    $this->assertEquals('uma', NumeroAreaPorExtenso::converteNumero(1, true));
    $this->assertEquals('duas', NumeroAreaPorExtenso::converteNumero(2, true));
    $this->assertEquals('duzentas', NumeroAreaPorExtenso::converteNumero(200, true));
    $this->assertEquals('trezentas e uma', NumeroAreaPorExtenso::converteNumero(301, true));
    $this->assertEquals('duas mil e uma', NumeroAreaPorExtenso::converteNumero(2001, true));
  }

  /**
   * Testa conversão apenas de metros quadrados
   */
  public function testConverteMetrosQuadrados(): void
  {
    $resultado = NumeroAreaPorExtenso::converteMetrosQuadrados(250);
    $esperado = 'duzentos e cinquenta metros quadrados';
    $this->assertEquals($esperado, $resultado);

    // Singular quando valor = 1
    $resultado = NumeroAreaPorExtenso::converteMetrosQuadrados(1);
    $esperado = 'um metro quadrado';
    $this->assertEquals($esperado, $resultado);
  }

  /**
   * Testa conversão apenas de centímetros quadrados
   */
  public function testConverteCentimetrosQuadrados(): void
  {
    $resultado = NumeroAreaPorExtenso::converteCentimetrosQuadrados(1500);
    $esperado = 'um mil e quinhentos centímetros quadrados';
    $this->assertEquals($esperado, $resultado);

    $resultado = NumeroAreaPorExtenso::converteCentimetrosQuadrados(50);
    $esperado = 'cinquenta centímetros quadrados';
    $this->assertEquals($esperado, $resultado);
  }

  /**
   * Testa casos extremos e edge cases
   */
  public function testCasosExtremos(): void
  {
    // Valores não numéricos
    $this->assertEquals('zero metros quadrados', NumeroAreaPorExtenso::converteMetrosQuadrados('abc'));
    $this->assertEquals('zero', NumeroAreaPorExtenso::converteNumero(''));

    // Área zerada
    $this->assertEquals('zero metros quadrados', NumeroAreaPorExtenso::converteAreaCompleta('0,00'));

    // Área só com centímetros
    $this->assertEquals(
      'zero metros quadrados, dois mil centímetros quadrados',
      NumeroAreaPorExtenso::converteAreaCompleta('0,20')
    );
  }

  /** @dataProvider areasInvalidas */
  public function testRejeitaErroDeDigitacao(string $metodo, string $area): void
  {
    $this->expectException(\InvalidArgumentException::class);
    NumeroAreaPorExtenso::$metodo($area);
  }

  public static function areasInvalidas(): iterable
  {
    $metodos = ['converteAreaCompletaEstrita', 'converteAreaComDecimetrosEstrita', 'converteAreaEmHectares'];
    foreach ($metodos as $metodo) {
      foreach (['12,3,4', '12.34', '1.23.456', '1,234.56', '12,', ',5', '1,23456', '',
                '-2', '1e3', '12 m²', '1 234', "12\n", '1000000000000000'] as $area) {
        yield [$metodo, $area];
      }
    }
  }

  public function testFormatosEstritos(): void
  {
    foreach (['0', '0012', '1.234.567', '26,5', '26,285', '1.234,0001'] as $area) {
      $this->assertSame(NumeroAreaPorExtenso::converteAreaCompleta($area), NumeroAreaPorExtenso::converteAreaCompletaEstrita($area));
      $this->assertSame(NumeroAreaPorExtenso::converteAreaComDecimetros($area), NumeroAreaPorExtenso::converteAreaComDecimetrosEstrita($area));
    }
    $this->assertSame('cem trilhões de hectares', NumeroAreaPorExtenso::converteAreaEmHectares('100.000.000.000.000'));
    $this->assertSame('doze metros quadrados, três mil centímetros quadrados', NumeroAreaPorExtenso::converteAreaCompleta('12,3,4'));
  }

  public function testConcordanciaDasEscalas(): void
  {
    $this->assertSame('dois milhões e uma', NumeroAreaPorExtenso::converteNumero(2000001, true));
    $this->assertSame('duzentos e dois bilhões, um milhão e duzentas mil', NumeroAreaPorExtenso::converteNumero('202001200000', true));
    $this->assertSame('um trilhão e duas', NumeroAreaPorExtenso::converteNumero('1000000000002', true));
  }

  /** @dataProvider equivalenciasAlqueires */
  public function testAlqueiresParaMetrosQuadrados(string $quantidade, string $tipo, string $esperado): void
  {
    $this->assertSame($esperado, NumeroAreaPorExtenso::alqueiresParaMetrosQuadrados($quantidade, $tipo));
  }

  public static function equivalenciasAlqueires(): array
  {
    return [
      ['1', 'paulista', '24200'],
      ['1', 'mineiro', '48400'],
      ['1', 'goiano', '48400'],
      ['1', 'baiano', '96800'],
      ['1', 'do-norte', '27225'],
      ['000,0000', 'mineiro', '0'],
      ['0,0001', 'do-norte', '2,7225'],
      ['0,9999', 'paulista', '24197,58'],
      ['1.234,5', 'baiano', '119499600'],
      ['10.000.000.000', 'baiano', '968000000000000'],
    ];
  }

  public function testEnumTipoAlqueire(): void
  {
    if (PHP_VERSION_ID < 80100) {
      $this->markTestSkipped('O enum nativo exige PHP 8.1.');
    }

    $this->assertCount(5, TipoAlqueire::cases());
    foreach (TipoAlqueire::cases() as $tipo) {
      $this->assertSame(
        NumeroAreaPorExtenso::alqueiresParaMetrosQuadrados('1,5', $tipo->value),
        NumeroAreaPorExtenso::alqueiresParaMetrosQuadrados('1,5', $tipo)
      );
    }
    $this->assertNull(TipoAlqueire::tryFrom('paulsita'));
  }

  /** @dataProvider alqueiresInvalidos */
  public function testRejeitaAlqueiresInvalidos(string $quantidade, string $tipo): void
  {
    $this->expectException(\InvalidArgumentException::class);
    NumeroAreaPorExtenso::alqueiresParaMetrosQuadrados($quantidade, $tipo);
  }

  public static function alqueiresInvalidos(): array
  {
    return [
      ['1,2,3', 'mineiro'], ['1', ''], ['1', 'alqueire'],
      ['1', 'paulsita'], ['11.000.000.000', 'baiano'],
    ];
  }

  public function testAreaEmHectares(): void
  {
    $this->assertSame('doze hectares, trinta e quatro ares e cinquenta e seis centiares', NumeroAreaPorExtenso::converteAreaEmHectares('12,3456'));
    $this->assertSame('um hectare e um centiare', NumeroAreaPorExtenso::converteAreaEmHectares('1,0001'));
    $this->assertSame('um are', NumeroAreaPorExtenso::converteAreaEmHectares('0,01'));
    $this->assertSame('cinquenta ares', NumeroAreaPorExtenso::converteAreaEmHectares('0,5'));
    $this->assertSame('zero hectares', NumeroAreaPorExtenso::converteAreaEmHectares('0,0000'));
    $this->assertSame('um milhão de hectares', NumeroAreaPorExtenso::converteAreaEmHectares('1.000.000'));
  }

  public function testDecimetrosQuadrados(): void
  {
    $this->assertSame('um decímetro quadrado', NumeroAreaPorExtenso::converteDecimetrosQuadrados('1'));
    $this->assertSame('trinta e cinco decímetros quadrados', NumeroAreaPorExtenso::converteDecimetrosQuadrados(35));
    $this->assertSame('zero decímetros quadrados', NumeroAreaPorExtenso::converteDecimetrosQuadrados(0));
  }

  public function testAreaComDecimetros(): void
  {
    $casos = [
      '1.500,35' => 'um mil e quinhentos metros quadrados, trinta e cinco decímetros quadrados',
      '1,01019' => 'um metro quadrado, um decímetro quadrado, um centímetro quadrado',
      '0,0001' => 'zero metros quadrados, um centímetro quadrado',
      '25,5' => 'vinte e cinco metros quadrados, cinquenta decímetros quadrados',
      '10,00' => 'dez metros quadrados',
    ];
    foreach ($casos as $area => $esperado) {
      $this->assertSame($esperado, NumeroAreaPorExtenso::converteAreaComDecimetros($area));
    }
  }

  /**
   * Testa remoção de formatação
   */
  public function testRemoverFormatacaoNumero(): void
  {
    $this->assertEquals('1500', NumeroAreaPorExtenso::removerFormatacaoNumero('1.500'));
    $this->assertEquals('1500.25', NumeroAreaPorExtenso::removerFormatacaoNumero('1.500,25'));
    $this->assertEquals('250', NumeroAreaPorExtenso::removerFormatacaoNumero('R$250'));
    $this->assertEquals('1000.50', NumeroAreaPorExtenso::removerFormatacaoNumero('R$ 1.000,50'));
  }

  /**
   * Testa cenários típicos de documentos imobiliários
   */
  public function testCenariosImobiliarios(): void
  {
    // Lotes típicos
    $lote7 = NumeroAreaPorExtenso::converteNumero(7);
    $this->assertEquals('sete', $lote7);

    $quadra12 = NumeroAreaPorExtenso::converteNumero(12);
    $this->assertEquals('doze', $quadra12);

    // Áreas típicas
    $area1 = NumeroAreaPorExtenso::converteAreaCompleta('450,00');
    $this->assertEquals('quatrocentos e cinquenta metros quadrados', $area1);

    $area2 = NumeroAreaPorExtenso::converteAreaCompleta('1200,50');
    $this->assertEquals('um mil e duzentos metros quadrados, cinco mil centímetros quadrados', $area2);
  }

  /**
   * Testa números grandes
   */
  public function testNumerosGrandes(): void
  {
    $resultado = NumeroAreaPorExtenso::converteNumero(1234567);
    $esperado = 'um milhão, duzentos e trinta e quatro mil, quinhentos e sessenta e sete';
    $this->assertEquals($esperado, $resultado);

    $resultado = NumeroAreaPorExtenso::converteAreaCompleta('10000,99');
    $esperado = 'dez mil metros quadrados, nove mil e novecentos centímetros quadrados';
    $this->assertEquals($esperado, $resultado);
  }

  /**
   * Testa consistência com diferentes formatos de entrada
   */
  public function testConsistenciaFormatos(): void
  {
    // Mesmo valor, formatos diferentes
    $formato1 = NumeroAreaPorExtenso::converteAreaCompleta('1500,25');
    $formato2 = NumeroAreaPorExtenso::converteAreaCompleta('1.500,25');

    $this->assertEquals($formato1, $formato2);

    // Testando com zeros à esquerda na parte decimal
    $resultado1 = NumeroAreaPorExtenso::converteAreaCompleta('100,05');
    $resultado2 = NumeroAreaPorExtenso::converteAreaCompleta('100,5');

    $this->assertStringContainsString('quinhentos centímetros quadrados', $resultado1);
    $this->assertStringContainsString('cinco mil centímetros quadrados', $resultado2);
  }
}
