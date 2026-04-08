 @foreach ($items as $item)
     <div class="group flex items-center justify-between px-6 py-5 hover:bg-gray-50 transition relative">

         <!-- LEFT -->
         <div class="flex items-start gap-4">

             <!-- Indicator -->
             <div
                 class="w-1.5 h-12 rounded-full
                                {{ $item->status == 'Selesai' ? 'bg-green-500' : 'bg-yellow-400' }}">
             </div>

             <div>
                 <h3 class="font-semibold text-gray-800 group-hover:text-primary transition">
                     {{ $item->nama_kegiatan }}
                 </h3>

                 <div class="mt-2 flex items-center gap-3 text-sm text-gray-500">
                     <span class="flex items-center gap-1">
                         <i class="fa-regular fa-calendar"></i>
                         Terjadwal
                     </span>
                 </div>
             </div>
         </div>

         <!-- RIGHT -->
         <div class="flex items-center gap-3">

             <span
                 class="text-xs px-3 py-1 rounded-full font-medium
                                {{ $item->status == 'Selesai' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                 {{ $item->status }}
             </span>

             <!-- Arrow -->
             <i class="fa-solid fa-chevron-right text-gray-400 group-hover:translate-x-1 transition"></i>
         </div>

     </div>
 @endforeach
