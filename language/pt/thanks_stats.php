<?php
/**
 *
 * Thanks For Posts.
 * Adds the ability to thank the author and to use per posts/topics/forum rating system based on the count of thanks.
 * An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

/**
* DO NOT CHANGE
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

$lang = array_merge($lang, [
	'ACL_U_VIEWTHANKSSTATS' => 'Pode ver as estatísticas de agradecimentos',
	'THANKS_STATS_ENABLE' => 'Estatísticas de agradecimentos',
	'THANKS_STATS_ENABLE_EXPLAIN' => 'Se ativado, utilizadores registados e convidados podem abrir a página pública de estatísticas de agradecimentos.',
	'THANKS_STATS' => 'Estatísticas de agradecimentos',
	'THANKS_STATS_EXPLAIN' => 'Uma visão pública de como a comunidade agradece.',
	'THANKS_STATS_PERIOD' => 'Período',
	'THANKS_STATS_PERIOD_7' => '7 dias',
	'THANKS_STATS_PERIOD_30' => '30 dias',
	'THANKS_STATS_PERIOD_90' => '90 dias',
	'THANKS_STATS_PERIOD_365' => 'Ano',
	'THANKS_STATS_PERIOD_ALL' => 'Todo o tempo',
	'THANKS_STATS_BASIC_NOTICE' => 'Inicie sessão para ver as estatísticas completas.',
	'THANKS_STATS_BASIC_NOTICE_LOGGED' => 'As estatísticas completas estão disponíveis para utilizadores com a permissão adequada.',
	'THANKS_STATS_TOTAL' => 'Agradecimentos no período',
	'THANKS_STATS_TOTAL_ALL' => 'Agradecimentos de sempre',
	'THANKS_STATS_GIVERS' => 'Utilizadores que agradeceram',
	'THANKS_STATS_RECEIVERS' => 'Utilizadores que receberam agradecimentos',
	'THANKS_STATS_PER_DAY' => 'Média por dia',
	'THANKS_STATS_GROWTH' => 'em relação ao período anterior',
	'THANKS_STATS_UNKNOWN_TIME' => '%d agradecimentos sem data não são apresentados na linha temporal.',
	'THANKS_STATS_RHYTHM' => 'Quando a comunidade agradece',
	'THANKS_STATS_NO_PERIOD_DATA' => 'Não há agradecimentos neste período.',
	'THANKS_STATS_TOP_RECEIVERS' => 'Mais agradecidos',
	'THANKS_STATS_TOP_GIVERS' => 'Mais generosos',
	'THANKS_STATS_UNIQUE_THANKERS' => 'Pessoas que agradeceram',
	'THANKS_STATS_UNIQUE_AUTHORS' => 'Autores diferentes',
	'THANKS_STATS_MUTUAL' => 'Agradecimentos mútuos',
	'THANKS_STATS_MUTUAL_RATE' => 'Proporção de pares mútuos',
	'THANKS_STATS_MUTUAL_PARTNERS' => 'Parceiros mútuos',
	'THANKS_STATS_RETURNING' => 'Leitores que regressam',
	'THANKS_STATS_RETURNING_COUNT' => 'Regressam / total',
	'THANKS_STATS_RETURNING_RATE' => 'Proporção',
	'THANKS_STATS_RISING' => 'Crescimento mais rápido',
	'THANKS_STATS_GROWTH_CURRENT' => 'Agora',
	'THANKS_STATS_GROWTH_PREVIOUS' => 'Antes',
	'THANKS_STATS_GROWTH_DELTA' => 'Alteração',
	'THANKS_STATS_NEWCOMERS' => 'Melhores novatos',
	'THANKS_STATS_DISTRIBUTION' => 'Distribuição dos agradecimentos recebidos',
	'THANKS_STATS_MEDIAN' => 'Mediana',
	'THANKS_STATS_P90' => 'Percentil 90',
	'THANKS_STATS_TOP10' => 'Proporção do top 10%',
	'THANKS_STATS_AVERAGE' => 'Média por utilizador',
	'THANKS_STATS_BUCKET_1' => '1',
	'THANKS_STATS_BUCKET_2_5' => '2–5',
	'THANKS_STATS_BUCKET_6_10' => '6–10',
	'THANKS_STATS_BUCKET_11_25' => '11–25',
	'THANKS_STATS_BUCKET_26_50' => '26–50',
	'THANKS_STATS_BUCKET_51_100' => '51–100',
	'THANKS_STATS_BUCKET_100_PLUS' => '100+',
	'THANKS_STATS_CLUB_100' => '100+ agradecimentos',
	'THANKS_STATS_CLUB_500' => '500+ agradecimentos',
	'THANKS_STATS_CLUB_1000' => '1000+ agradecimentos',
	'THANKS_STATS_RECORDS' => 'Recordes do período',
	'THANKS_STATS_BEST_DAY' => 'Dia mais ativo',
	'THANKS_STATS_BEST_HOUR' => 'Hora mais ativa',
	'THANKS_STATS_BEST_POST' => 'Mensagem do período',
	'THANKS_STATS_BEST_TOPIC' => 'Tópico do período',
	'THANKS_STATS_FIRST_THANKS' => 'Primeiro agradecimento',
	'THANKS_STATS_LAST_THANKS' => 'Último agradecimento',
	'THANKS_STATS_FORUMS' => 'Agradecimentos por fórum',
	'THANKS_STATS_FORUM_COUNT' => 'Agradecimentos',
	'THANKS_STATS_GIVERS_SHORT' => 'Agradeceram',
	'THANKS_STATS_RECEIVERS_SHORT' => 'Receberam',
	'THANKS_STATS_FORUM_SHARE' => 'Proporção',
	'THANKS_STATS_UNKNOWN_FORUM' => 'Fórum desconhecido',
	'THANKS_STATS_PERSONAL' => 'O meu contributo',
	'THANKS_STATS_MY_PERIOD' => 'No período (recebidos / dados)',
	'THANKS_STATS_MY_TOTAL' => 'De sempre (recebidos / dados)',
	'THANKS_STATS_MY_RANK' => 'A minha posição',
	'THANKS_STATS_MY_PERCENTILE' => 'Percentil',
	'THANKS_STATS_MY_MUTUAL' => 'Parceiros mútuos',
	'THANKS_STATS_MY_STREAK' => 'Melhor sequência (dias)',
	'THANKS_STATS_MY_TOP_POST' => 'A minha melhor mensagem',
	'THANKS_STATS_MY_TOP_FORUM' => 'O meu fórum preferido',
	'THANKS_STATS_MY_TOP_GIVER' => 'Quem mais me agradece',
	'THANKS_STATS_MY_TOP_AUTHOR' => 'A quem mais agradeço',
	'THANKS_STATS_NO_DATA' => 'Ainda não há agradecimentos.',
	'THANKS_STATS_DISABLED' => 'As estatísticas de agradecimentos estão desativadas.',
]);
