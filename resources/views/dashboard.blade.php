@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid py-4">

    {{-- HERO --}}
    @include('dashboard.hero')

    {{-- KPI --}}
    @include('dashboard.kpi')

    {{-- CHART --}}
    @include('dashboard.charts')

    {{-- BOTTOM --}}
    <div class="row g-4">

        <div class="col-lg-8">
            @include('dashboard.latest')
        </div>

        <div class="col-lg-4">
            @include('dashboard.sidebar')
        </div>

    </div>

</div>

@endsection

@push('styles')

<style>

.card{
    transition:.25s ease;
}

.card:hover{
    transform:translateY(-5px);
    box-shadow:0 20px 40px rgba(0,0,0,.10);
}

.rounded-circle{
    transition:.25s;
}

.card:hover .rounded-circle{
    transform:scale(1.08);
}

.btn{
    transition:.2s;
}

.btn:hover{
    transform:translateX(4px);
}

</style>

@endpush


@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>


function updateCurrentTime() {

    const now = new Date();

    const tanggal = now.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric'
    });

    const jam = now.toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });

    document.getElementById('currentTime').innerHTML =
        `${tanggal} • ${jam} WIB`;

}

updateCurrentTime();

setInterval(updateCurrentTime, 1000);

//
// ================= BAR CHART =================
//

const kampusCtx = document.getElementById('kampusChart').getContext('2d');

const kampusGradient = kampusCtx.createLinearGradient(0,0,0,350);

kampusGradient.addColorStop(0,'#1E4D9A');
kampusGradient.addColorStop(.5,'#163A76');
kampusGradient.addColorStop(1,'#0B2550');

new Chart(kampusCtx,{

    type:'bar',

    data:{

        labels:@json($chartPerguruan->pluck('perguruan_tinggi')),

        datasets:[{

            label:'Jumlah Mahasiswa',

            data:@json($chartPerguruan->pluck('total')),

            backgroundColor:kampusGradient,

            borderRadius:12,

            borderSkipped:false,

            maxBarThickness:60

        }]

    },

    options:{

        responsive:true,

        maintainAspectRatio:false,

        animation:{
            duration:1500
        },

        plugins:{

            legend:{
                display:false
            },

            tooltip:{
                backgroundColor:'#163A76',
                padding:12,
                displayColors:false,
                titleColor:'#fff',
                bodyColor:'#fff'
            },

        },

        scales:{

            x:{
                grid:{
                    display:false
                }
            },

            y:{
                beginAtZero:true,
            grid:{
                color:'rgba(22,58,118,.10)'
            }
            }

        }

    }

});


//
// ================= PIE CHART =================
//

new Chart(document.getElementById('beasiswaChart'),{

    type:'doughnut',

    data:{

        labels:@json($chartBeasiswa->pluck('jenis_beasiswa')),

        datasets:[{

            data:@json($chartBeasiswa->pluck('total')),

            backgroundColor:[
                '#0F2C5C',   
                '#1E4D9A',   
                '#3F6FB5',   
                '#6E90C8',   
                '#9DB7DE',   
                '#C9D9F0'    
            ],

            borderWidth:4,
            borderColor:'#ffffff',
            hoverOffset:12

        }]

    },

    options:{

        responsive:true,

        maintainAspectRatio:false,

        cutout:'65%',

        plugins:{

        legend:{
            position:'bottom',

            labels:{
                usePointStyle:true,
                pointStyle:'circle',
                padding:20,
                color:'#163A76',
                font:{
                    size:13,
                    weight:'600'
                }
            }
        }

        }

    }


});


//
// ================= LINE CHART =================
//

const tahunCtx=document.getElementById('tahunChart').getContext('2d');

const lineGradient = tahunCtx.createLinearGradient(0,0,0,350);

lineGradient.addColorStop(0,'rgba(22,58,118,.35)');
lineGradient.addColorStop(1,'rgba(22,58,118,0)');

new Chart(tahunCtx,{

    type:'line',

    data:{

        labels:@json($chartTahun->pluck('tahun_genbi')),

        datasets:[{

            label:'Mahasiswa',

            data:@json($chartTahun->pluck('total')),

            borderColor:'#163A76',

            backgroundColor:lineGradient,

            fill:true,

            tension:.45,

            pointRadius:5,

            pointHoverRadius:8,

            pointBackgroundColor:'#163A76',

            pointBorderColor:'#ffffff',

            pointBorderWidth:2,

            borderWidth:3

        }]

    },

    options:{

        responsive:true,

        maintainAspectRatio:false,

        animation:{
            duration:1500
        },

    plugins:{

        legend:{
            display:false
        },

        tooltip:{
            backgroundColor:'#163A76',
            titleColor:'#ffffff',
            bodyColor:'#ffffff',
            padding:12,
            displayColors:false
        }

    },

        scales:{

            x:{
                grid:{
                    display:false
                }
            },

            y:{
                beginAtZero:true,
            grid:{
                color:'rgba(22,58,118,.10)'
            }
            }

        }

    }

});

</script>

@endpush