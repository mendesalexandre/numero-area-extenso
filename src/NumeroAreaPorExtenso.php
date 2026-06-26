<?php

declare(strict_types=1);

namespace NumeroAreaExtenso;

/**
 * Classe para conversão de números e áreas para formato por extenso
 *
 * Especializada para documentos imobiliários, escrituras e registros.
 * Converte áreas em metros quadrados e centímetros quadrados.
 *
 * @package NumeroAreaExtenso
 * @author Alexandre Teixeira Mendes <alex.fnvip@gmail.com>
 * @version 1.0.0
 * @license MIT
 */
class NumeroAreaPorExtenso
{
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
    $area = str_replace('.', '', $area); // Remove pontos de milhares
    $partes = explode(',', $area);

    $metrosQuadrados = intval($partes[0]);
    $centimetrosQuadrados = 0;

    if (isset($partes[1]) && intval($partes[1]) > 0) {
      // Converte a parte decimal de m² para cm² (1 m² = 10.000 cm²).
      // A fração decimal, normalizada para 4 dígitos à direita, JÁ é o valor em cm²:
      //   "35"  -> "3500" = 3.500 cm²  (0,35 m²)
      //   "05"  -> "0500" =   500 cm²  (0,05 m²)
      //   "5"   -> "5000" = 5.000 cm²  (0,5 m²)
      //   "620" -> "6200" = 6.200 cm²  (0,620 m²)
      //   "285" -> "2850" = 2.850 cm²  (0,285 m²)
      // Mais de 4 casas: trunca na precisão de cm² (4ª casa de m²).
      $decimalStr = str_pad(substr($partes[1], 0, 4), 4, '0', STR_PAD_RIGHT);
      $centimetrosQuadrados = intval($decimalStr);
    }

    $unidadeMetros = $metrosQuadrados == 1 ? 'metro quadrado' : 'metros quadrados';
    $resultado = self::numeroParaExtenso($metrosQuadrados) . ' ' . $unidadeMetros;

    if ($centimetrosQuadrados > 0) {
      $unidadeCm = $centimetrosQuadrados == 1 ? 'centímetro quadrado' : 'centímetros quadrados';
      $resultado .= ', ' . self::numeroParaExtenso($centimetrosQuadrados) . ' ' . $unidadeCm;
    }

    return $resultado;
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

    if ($bolPalavraFeminina) {
      $u = array(
        "",
        "uma",
        "duas",
        "três",
        "quatro",
        "cinco",
        "seis",
        "sete",
        "oito",
        "nove"
      );
      $c = array(
        "",
        "cento",
        "duzentas",
        "trezentas",
        "quatrocentas",
        "quinhentas",
        "seiscentas",
        "setecentas",
        "oitocentas",
        "novecentas"
      );
    }

    $escala = array("", "mil", "milhões", "bilhões", "trilhões");
    $escala_singular = array("", "mil", "milhão", "bilhão", "trilhão");

    $valor = number_format($valor, 0, "", "");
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

        $textoGrupo = "";

        // Centenas
        if ($centena > 0) {
          if ($grupo == 100) {
            $textoGrupo = "cem";
          } else {
            $textoGrupo = $c[$centena];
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
            $textoGrupo .= $u[$unidade];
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
