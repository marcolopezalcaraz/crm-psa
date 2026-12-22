<?php

require_once dirname(__DIR__) . '/app/Sasyf/SasyfConnection.php';
require_once dirname(__DIR__) . '/app/Sasyf/SasyfClientDashboard.php';
require_once dirname(__DIR__) . '/app/Sasyf/SasyfReadRepository.php';
require_once dirname(__DIR__) . '/app/Sasyf/SasyfRoutes.php';

function sasyf_read_repository(): SasyfReadRepository
{
    return new SasyfReadRepository(SasyfConnection::connect());
}
