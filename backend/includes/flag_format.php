<?php

const FLAG_FORMAT_ERROR = 'Invalid flag format. Use HNUCTF{...} with a non-empty answer.';

function isValidFlagFormat($flag) {
    return is_string($flag) && preg_match('/^HNUCTF\{[^{}\r\n]+\}$/D', trim($flag)) === 1;
}
