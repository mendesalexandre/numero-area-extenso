<?php

declare(strict_types=1);

namespace NumeroAreaExtenso;

use InvalidArgumentException;

/**
 * Classe para conversão de números e áreas para formato por extenso
 *
 * Especializada para documentos imobiliários, escrituras e registros.
 * Converte áreas em metros, decímetros e centímetros quadrados.
 *
 * @package NumeroAreaExtenso
 * @author Alexandre Teixeira Mendes <alex.fnvip@gmail.com>
 * @license MIT
 */
class NumeroAreaPorExtenso
{
  private const METROS_POR_ALQUEIRE = [
    'paulista' => 24200,
    'mineiro' => 48400,
    'goiano' => 48400,
    'baiano' => 96800,
    'do-norte' => 27225,
  ];

  /**
   * Remove formatação de números (pontos, R$, etc.)
   *
   * @param string $strNumero Número com formatação
   * @return string Número limpo
   */
  public static function removerFormatacaoNumero(string $strNumero): string
  {
    $strNumero = trim(str_replace("R$", "", $strNumero));
    $vetVirgula = explode(",", $strNumero);

    if (count($vetVirgula) == 1) {
      $acentos = array(".");
      $resultado = str_replace($acentos, "", $strNumero);
      return $resultado;
    } else if (count($vetVirgula) != 2) {
      return $strNumero;
    }

    $strNumero = $vetVirgula[0];
    $strDecimal = mb_substr($vetVirgula[1], 0, 2);

    $acentos = array(".");
    $resultado = str_replace($acentos, "", $strNumero);
    $resultado = $resultado . "." . $strDecimal;

    return $resultado;
  }

  /**
   * Converte área completa para extenso (metros quadrados + centímetros quadrados)
   *
   * @param string $area Área no formato "1207,35"
   * @return string Área por extenso
   *
   * @example converteAreaCompleta('1207,35') retorna "um mil, duzentos e sete metros quadrados, três mil e quinhentos centímetros quadrados"
   * @example converteAreaCompleta('360,00') retorna "trezentos e sessenta metros quadrados"
   */
  public static function converteAreaCompleta(string $area): string
  {
    return self::formatarAreaCompleta(self::separarArea($area), false);
  }

  /** Escreve a fração em dm² e preserva o restante em cm². */
  public static function converteAreaComDecimetros(string $area): string
  {
    return self::formatarAreaCompleta(self::separarArea($area), true);
  }

  public static function converteAreaCompletaEstrita(string $area): string
  {
    return self::formatarAreaCompleta(self::separarAreaEstrita($area), false);
  }

  public static function converteAreaComDecimetrosEstrita(string $area): string
  {
    return self::formatarAreaCompleta(self::separarAreaEstrita($area), true);
  }

  /** Leitura compatível com os formatos aceitos pelos métodos originais. */
  private static function separarArea(string $area): array
  {
    $partes = explode(',', str_replace('.', '', $area));
    $fracao = $partes[1] ?? '';
    $fracaoNormalizada = intval($fracao) > 0
      ? intval(str_pad(substr($fracao, 0, 4), 4, '0'))
      : 0;

    return [intval($partes[0]), $fracaoNormalizada];
  }

  /** Retorna a parte inteira e a fração como um inteiro entre 0 e 9999. */
  private static function separarAreaEstrita(string $area): array
  {
    $formato = '/\A([0-9]{1,15}|[0-9]{1,3}(?:\.[0-9]{3}){1,4})(?:,([0-9]{1,4}))?\z/';
    if (preg_match($formato, $area, $partes) !== 1) {
      throw new InvalidArgumentException(
        'Área inválida. Informe até 15 dígitos inteiros, com ponto opcional a cada três dígitos, '
        . 'e até quatro casas após a vírgula. Exemplo: 1.234,5678.'
      );
    }

    return [str_replace('.', '', $partes[1]), intval(str_pad($partes[2] ?? '', 4, '0'))];
  }

  private static function formatarAreaCompleta(array $partes, bool $usarDecimetros): string
  {
    [$metrosQuadrados, $centimetrosQuadrados] = $partes;
    $resultado = self::converteMetrosQuadrados($metrosQuadrados);
    if ($usarDecimetros && $centimetrosQuadrados >= 100) {
      $resultado .= ', ' . self::converteDecimetrosQuadrados(intdiv($centimetrosQuadrados, 100));
      $centimetrosQuadrados %= 100;
    }

    if ($centimetrosQuadrados > 0) {
      $resultado .= ', ' . self::converteCentimetrosQuadrados($centimetrosQuadrados);
    }

    return $resultado;
  }

  /**
   * Retorna m² em formato brasileiro, sem agrupamento e com precisão de cm².
   *
   * @param TipoAlqueire|string $tipo
   */
  public static function alqueiresParaMetrosQuadrados(string $quantidade, $tipo): string
  {
    if ($tipo instanceof TipoAlqueire) {
      $tipo = $tipo->value;
    }
    if (!is_string($tipo)) {
      throw new \TypeError('O tipo do alqueire deve ser uma string ou TipoAlqueire.');
    }
    if (!isset(self::METROS_POR_ALQUEIRE[$tipo])) {
      throw new InvalidArgumentException('Tipo de alqueire inválido. Use ' . implode(', ', array_keys(self::METROS_POR_ALQUEIRE)) . '.');
    }

    [$inteiro, $fracao] = self::separarAreaEstrita($quantidade);
    $fator = self::METROS_POR_ALQUEIRE[$tipo];
    $produtoFracao = $fracao * $fator;
    $centimetros = $produtoFracao % 10000;
    $transporte = intdiv($produtoFracao, 10000);

    // Multiplica por dígito para preservar áreas grandes também em PHP de 32 bits.
    $metros = '';
    for ($i = strlen($inteiro) - 1; $i >= 0; --$i) {
      $produto = (int) $inteiro[$i] * $fator + $transporte;
      $metros = ($produto % 10) . $metros;
      $transporte = intdiv($produto, 10);
    }
    $metros = ltrim($transporte . $metros, '0');
    $metros = $metros === '' ? '0' : $metros;
    if (strlen($metros) > 15) {
      throw new InvalidArgumentException('Área convertida excede o limite de 15 dígitos inteiros em m².');
    }

    $decimais = rtrim(str_pad((string) $centimetros, 4, '0', STR_PAD_LEFT), '0');
    return $decimais === '' ? $metros : $metros . ',' . $decimais;
  }

  /** Recebe hectares em formato brasileiro e escreve a área até o centiare. */
  public static function converteAreaEmHectares(string $area): string
  {
    [$hectares, $fracao] = self::separarAreaEstrita($area);
    $ares = intdiv($fracao, 100);
    $centiares = $fracao % 100;
    $unidades = [];
    if ($hectares > 0 || $fracao === 0) {
      $unidade = $hectares == 1 ? 'hectare' : 'hectares';
      if ($hectares > 0 && substr($hectares, -6) === '000000') {
        $unidade = 'de hectares';
      }
      $unidades[] = self::numeroParaExtenso($hectares) . ' ' . $unidade;
    }
    if ($ares > 0) {
      $unidades[] = self::numeroParaExtenso($ares) . ($ares === 1 ? ' are' : ' ares');
    }
    if ($centiares > 0) {
      $unidades[] = self::numeroParaExtenso($centiares) . ($centiares === 1 ? ' centiare' : ' centiares');
    }

    $ultima = array_pop($unidades);
    return $unidades ? implode(', ', $unidades) . ' e ' . $ultima : $ultima;
  }

  /**
   * Converte apenas metros quadrados para extenso
   *
   * @param mixed $valor Valor numérico
   * @return string Metros quadrados por extenso
   *
   * @example converteMetrosQuadrados(250) retorna "duzentos e cinquenta metros quadrados"
   */
  public static function converteMetrosQuadrados($valor): string
  {
    if (!is_numeric($valor)) {
      $valor = 0;
    }

    $unidade = $valor == 1 ? 'metro quadrado' : 'metros quadrados';
    return self::numeroParaExtenso($valor) . ' ' . $unidade;
  }

  /** Escreve por extenso uma quantidade inteira já expressa em dm². */
  public static function converteDecimetrosQuadrados($valor): string
  {
    $unidade = is_numeric($valor) && $valor == 1 ? 'decímetro quadrado' : 'decímetros quadrados';
    return self::converteNumero($valor) . ' ' . $unidade;
  }

  /**
   * Converte apenas centímetros quadrados para extenso
   *
   * @param mixed $valor Valor numérico
   * @return string Centímetros quadrados por extenso
   *
   * @example converteCentimetrosQuadrados(1500) retorna "um mil e quinhentos centímetros quadrados"
   */
  public static function converteCentimetrosQuadrados($valor): string
  {
    if (!is_numeric($valor)) {
      $valor = 0;
    }

    $unidade = $valor == 1 ? 'centímetro quadrado' : 'centímetros quadrados';
    return self::numeroParaExtenso($valor) . ' ' . $unidade;
  }

  /**
   * Converte número simples para extenso (para lotes, quadras, etc)
   *
   * @param mixed $valor Valor numérico
   * @param bool $bolPalavraFeminina Se true, usa forma feminina
   * @return string Número por extenso
   *
   * @example converteNumero(15) retorna "quinze"
   * @example converteNumero(1, true) retorna "uma"
   */
  public static function converteNumero($valor, bool $bolPalavraFeminina = false): string
  {
    // Converte string vazia, null ou valores não numéricos para 0
    if (empty($valor) || !is_numeric($valor)) {
      $valor = 0;
    }

    return self::numeroParaExtenso($valor, $bolPalavraFeminina);
  }

  /**
   * Método principal para conversão de números para extenso
   *
   * @param mixed $valor Valor a ser convertido
   * @param bool $bolPalavraFeminina Se true, usa forma feminina
   * @return string Número por extenso
   */
  private static function numeroParaExtenso($valor, bool $bolPalavraFeminina = false): string
  {
    if (!is_numeric($valor)) {
      $valor = 0;
    }

    if ($valor == 0) {
      return "zero";
    }

    $c = array(
      "",
      "cento",
      "duzentos",
      "trezentos",
      "quatrocentos",
      "quinhentos",
      "seiscentos",
      "setecentos",
      "oitocentos",
      "novecentos"
    );
    $d = array(
      "",
      "dez",
      "vinte",
      "trinta",
      "quarenta",
      "cinquenta",
      "sessenta",
      "setenta",
      "oitenta",
      "noventa"
    );
    $d10 = array(
      "dez",
      "onze",
      "doze",
      "treze",
      "quatorze",
      "quinze",
      "dezesseis",
      "dezessete",
      "dezoito",
      "dezenove"
    );
    $u = array(
      "",
      "um",
      "dois",
      "três",
      "quatro",
      "cinco",
      "seis",
      "sete",
      "oito",
      "nove"
    );

    $unidadesFemininas = [1 => 'uma', 2 => 'duas'] + $u;
    $escala = array("", "mil", "milhões", "bilhões", "trilhões");
    $escala_singular = array("", "mil", "milhão", "bilhão", "trilhão");

    $valor = number_format((float) $valor, 0, "", "");
    $grupos = array();

    // Divide o número em grupos de 3 dígitos
    while (strlen($valor) > 0) {
      if (strlen($valor) >= 3) {
        array_unshift($grupos, substr($valor, -3));
        $valor = substr($valor, 0, -3);
      } else {
        array_unshift($grupos, $valor);
        $valor = "";
      }
    }

    $resultado = array();
    $valoresGrupos = array(); // valor numérico (0-999) de cada grupo adicionado em $resultado
    $totalGrupos = count($grupos);

    for ($i = 0; $i < $totalGrupos; $i++) {
      $grupo = intval($grupos[$i]);
      $posicaoEscala = $totalGrupos - $i - 1;

      if ($grupo > 0) {
        $centena = intval($grupo / 100);
        $dezena = intval(($grupo % 100) / 10);
        $unidade = $grupo % 10;

        // Milhão, bilhão e trilhão são masculinos mesmo ao contar palavras femininas.
        $grupoFeminino = $bolPalavraFeminina && $posicaoEscala < 2;
        $textoGrupo = "";

        // Centenas
        if ($centena > 0) {
          if ($grupo == 100) {
            $textoGrupo = "cem";
          } else {
            $textoGrupo = $c[$centena];
            if ($grupoFeminino && $centena >= 2) {
              $textoGrupo = substr($textoGrupo, 0, -2) . 'as';
            }
          }
        }

        // Dezenas e unidades
        if ($dezena == 1) {
          // Números de 10 a 19
          if (!empty($textoGrupo)) $textoGrupo .= " e ";
          $textoGrupo .= $d10[$unidade];
        } else {
          // Dezenas
          if ($dezena > 1) {
            if (!empty($textoGrupo)) $textoGrupo .= " e ";
            $textoGrupo .= $d[$dezena];
          }

          // Unidades
          if ($unidade > 0) {
            if (!empty($textoGrupo)) $textoGrupo .= " e ";
            $textoGrupo .= $grupoFeminino ? $unidadesFemininas[$unidade] : $u[$unidade];
          }
        }

        // Adiciona escala (mil, milhão, etc.)
        if ($posicaoEscala > 0) {
          if ($grupo == 1) {
            $textoGrupo .= " " . $escala_singular[$posicaoEscala];
          } else {
            $textoGrupo .= " " . $escala[$posicaoEscala];
          }
        }

        $resultado[] = $textoGrupo;
        $valoresGrupos[] = $grupo;
      }
    }

    // Junta os grupos respeitando a regra de conjunção do português:
    // a conjunção "e" liga ao último grupo apenas quando ele é "simples" —
    // menor que 100 (ex.: "dois mil e quatorze") ou centena exata
    // (100, 200, 900... → "dois mil e trezentos"). Quando o último grupo é
    // composto (>= 100 e não redondo), usa-se vírgula:
    // "dois mil, quatrocentos e oitenta e três".
    if (count($resultado) == 1) {
      return $resultado[0];
    }

    $ultimo = array_pop($resultado);
    $valorUltimo = array_pop($valoresGrupos);

    $ligaComE = $valorUltimo < 100 || $valorUltimo % 100 === 0;
    $conector = $ligaComE ? " e " : ", ";

    return implode(", ", $resultado) . $conector . $ultimo;
  }
}
