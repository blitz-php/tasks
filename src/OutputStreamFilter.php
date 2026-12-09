<?php

declare(strict_types=1);

/**
 * This file is part of BlitzPHP Tasks.
 *
 * (c) 2025 Dimitri Sitchet Tomkeu <devcode.dst@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace BlitzPHP\Tasks;

use php_user_filter;
use stdClass;

/**
 * Filtre de flux PHP utilisé en interne pour capturer la sortie écrite directement
 * sur STDOUT/STDERR (par ex. via Ahc\Cli\Output\Writer) sans l'interrompre.
 *
 * @internal
 */
final class OutputStreamFilter extends php_user_filter
{
    public const FILTER_NAME = 'blitz.tasks.output_capture';

    /**
     * {@inheritDoc}
     *
     * @param resource $in
     * @param resource $out
     * @param int      $consumed
     */
    public function filter($in, $out, &$consumed, bool $closing): int
    {
        while ($bucket = stream_bucket_make_writeable($in)) {
            if ($this->params instanceof stdClass && isset($this->params->buffer) && is_string($this->params->buffer)) {
                $this->params->buffer .= $bucket->data;
            }

            $consumed = (int) $consumed + (int) $bucket->datalen;

            stream_bucket_append($out, $bucket);
        }

        return PSFS_PASS_ON;
    }
}
