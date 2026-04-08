 @foreach ($items as $item)
     <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 active:scale-[0.98] transition">

         <!-- Judul -->
         <div class="flex justify-between items-start">
             <h3 class="font-semibold text-gray-800 leading-tight">
                 {{ $item->nama_kegiatan }}
             </h3>

             <!-- Status -->
             <span
                 class="text-xs px-2 py-1 rounded-full
                        {{ $item->status == 'Selesai' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                 {{ $item->status ?? '-' }}
             </span>
         </div>

         <!-- Info -->
         <div class="mt-2 text-sm text-gray-500 flex items-center gap-2">
             <i class="fa-regular fa-clock"></i>
             <span>Kegiatan terjadwal</span>
         </div>

     </div>
 @endforeach
