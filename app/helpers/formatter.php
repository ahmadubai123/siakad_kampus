<?php

function formatDate($date)
{
    return date('d-m-Y', strtotime($date));
}

function formatDateTime($datetime)
{
    return date('d-m-Y H:i:s', strtotime($datetime));
}

function formatRataNilai($nilai)
{
    return number_format($nilai, 2);
}

function badgeGrade($grade)
{
    switch ($grade) {

        case 'A':
            return '<span class="badge bg-success">A</span>';

        case 'B':
            return '<span class="badge bg-primary">B</span>';

        case 'C':
            return '<span class="badge bg-warning text-dark">C</span>';

        case 'D':
            return '<span class="badge bg-danger">D</span>';

        default:
            return '<span class="badge bg-dark">E</span>';
    }
}

function badgeRole($role)
{
    if ($role === 'admin') {
        return '<span class="badge bg-danger">Admin</span>';
    }

    return '<span class="badge bg-success">Mahasiswa</span>';
}