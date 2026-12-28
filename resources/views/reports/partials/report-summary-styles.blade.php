<style>
    .panel-body > .row,
    .panel-body > .sams-table-shell,
    .panel-body > table,
    .panel-body > .alert,
    .panel-body > .text-right {
        clear: both;
    }
    .sams-report-summary {
        clear: both;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
        width: 100%;
        margin: 0 0 16px;
        float: none;
    }
    .sams-report-summary-card {
        min-width: 0;
        border: 1px solid rgb(219, 219, 223);
        background: #fff;
        padding: 14px 16px;
    }
    .sams-report-summary-card .value {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: rgb(0, 143, 245);
        line-height: 1.2;
    }
    .sams-report-summary-card .label {
        margin: 4px 0 0;
        color: #667085;
        font-size: 12px;
        text-transform: uppercase;
    }
    .sams-report-summary-card .actions {
        margin-top: 10px;
    }
    @media (max-width: 767px) {
        .sams-report-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .sams-report-summary-card:last-child:nth-child(odd) {
            grid-column: 1 / -1;
        }
    }
</style>
