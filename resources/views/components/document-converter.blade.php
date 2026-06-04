<div class="max-w-6xl mx-auto">
    <div class="bg-white/80 backdrop-blur-xl shadow-xl shadow-gray-200/50 rounded-3xl p-8 sm:p-10 border border-gray-100 transition-all duration-500 ease-in-out">
        
        @if(!$isHaltedForPreview)
            <div class="mb-8">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Convert Student List</h2>
                <p class="text-gray-500 mt-2">Upload your `.txt` queue log to instantly parse and convert it into structured formats.</p>
            </div>
            
            <form wire:submit="parseAndPreview" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <label class="block text-sm font-semibold text-gray-700">Document Title</label>
                        <input type="text" wire:model="title" required placeholder="e.g., Konvokesyen Sesi Petang" 
                            class="block w-full rounded-xl border-gray-200 shadow-sm px-4 py-3 bg-gray-50/50 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-colors">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-sm font-semibold text-gray-700">Generated Date</label>
                        <input type="date" wire:model="generatedInputDate" readonly 
                            class="block w-full rounded-xl border-gray-200 shadow-sm px-4 py-3 bg-gray-100 text-gray-500 cursor-not-allowed">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Description (Optional)</label>
                    <textarea wire:model="description" rows="2" placeholder="Add any specific notes about this batch..." 
                        class="block w-full rounded-xl border-gray-200 shadow-sm px-4 py-3 bg-gray-50/50 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-colors"></textarea>
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Upload Text File (.txt)</label>
                    
                    <div class="mt-2 flex justify-center rounded-2xl border border-dashed {{ $file ? 'border-emerald-400 bg-emerald-50/50' : 'border-gray-300 hover:border-indigo-400 hover:bg-indigo-50/30' }} px-6 py-10 transition-all">
                        <div class="text-center">
                            
                            @if($file)
                            <svg class="mx-auto h-12 w-12 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div class="mt-4 flex text-sm leading-6 text-gray-900 justify-center font-bold">
                                {{ $file->getClientOriginalName() }}
                            </div>
                            <div class="mt-1 flex text-xs leading-5 text-gray-500 justify-center">
                                <label for="file-upload" class="relative cursor-pointer font-semibold text-indigo-600 hover:text-indigo-500 transition-colors">
                                    <span>Change file</span>
                                    <input id="file-upload" type="file" wire:model="file" accept=".txt" class="sr-only">
                                </label>
                            </div>
                        @else
                            <svg class="mx-auto h-12 w-12 text-gray-300" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M1.5 6a2.25 2.25 0 012.25-2.25h16.5A2.25 2.25 0 0122.5 6v12a2.25 2.25 0 01-2.25 2.25H3.75A2.25 2.25 0 011.5 18V6zM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0021 18v-1.94l-2.69-2.689a1.5 1.5 0 00-2.12 0l-.88.879.97.97a.75.75 0 11-1.06 1.06l-5.16-5.159a1.5 1.5 0 00-2.12 0L3 16.061zm10.125-7.81a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0z" clip-rule="evenodd" />
                            </svg>
                            <div class="mt-4 flex text-sm leading-6 text-gray-600 justify-center">
                                <label for="file-upload-empty" class="relative cursor-pointer font-semibold text-indigo-600 hover:text-indigo-500 transition-colors">
                                    <span>Upload a file</span>
                                    <input id="file-upload-empty" type="file" wire:model="file" accept=".txt" required class="sr-only">
                                </label>
                                <p class="pl-1">or drag and drop</p>
                            </div>
                            <p class="text-xs leading-5 text-gray-500">TXT files only</p>
                        @endif

                        </div>
                    </div>
                    
                    <div wire:loading wire:target="file" class="text-sm font-medium text-indigo-600 mt-2 flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Uploading document...
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full sm:w-auto flex justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-all hover:shadow-lg hover:shadow-indigo-200 hover:-translate-y-0.5 cursor-pointer">
                        Process & Preview Data
                    </button>
                </div>
            </form>

        @else
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-8">
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">{{ $title }}</h2>
                    <p class="text-gray-600 mt-2 text-lg">{{ $description }}</p>
                    <div class="flex items-center gap-4 mt-3">
                        <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">
                            Generated: {{ $generatedDate }}
                        </span>
                        <span class="inline-flex items-center rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                            {{ count($previewData) }} Records Found
                        </span>
                    </div>
                </div>
                
                <button wire:click="returnToEdit" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-gray-900 transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Edit
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
                <button wire:click="exportToExcel" wire:loading.attr="disabled" class="group flex items-center justify-center gap-3 rounded-xl bg-emerald-500 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-emerald-400 transition-all hover:shadow-lg hover:shadow-emerald-200 hover:-translate-y-0.5 cursor-pointer disabled:opacity-70 disabled:hover:-translate-y-0 disabled:cursor-wait">
                    <svg wire:loading.remove wire:target="exportToExcel" class="w-5 h-5 opacity-70 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    
                    <svg wire:loading wire:target="exportToExcel" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    
                    <span wire:loading.remove wire:target="exportToExcel">Generate XLSX</span>
                    <span wire:loading wire:target="exportToExcel">Generating...</span>
                </button>
                
                <button wire:click="exportToCsv" wire:loading.attr="disabled" class="group flex items-center justify-center gap-3 rounded-xl bg-blue-500 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-400 transition-all hover:shadow-lg hover:shadow-blue-200 hover:-translate-y-0.5 cursor-pointer disabled:opacity-70 disabled:hover:-translate-y-0 disabled:cursor-wait">
                    <svg wire:loading.remove wire:target="exportToCsv" class="w-5 h-5 opacity-70 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                    
                    <svg wire:loading wire:target="exportToCsv" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    
                    <span wire:loading.remove wire:target="exportToCsv">Generate CSV</span>
                    <span wire:loading wire:target="exportToCsv">Generating...</span>
                </button>
                
                <button wire:click="exportToPdf" wire:loading.attr="disabled" class="group flex items-center justify-center gap-3 rounded-xl bg-rose-500 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-rose-400 transition-all hover:shadow-lg hover:shadow-rose-200 hover:-translate-y-0.5 cursor-pointer disabled:opacity-70 disabled:hover:-translate-y-0 disabled:cursor-wait">
                    <svg wire:loading.remove wire:target="exportToPdf" class="w-5 h-5 opacity-70 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    
                    <svg wire:loading wire:target="exportToPdf" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    
                    <span wire:loading.remove wire:target="exportToPdf">Generate PDF</span>
                    <span wire:loading wire:target="exportToPdf">Generating...</span>
                </button>
            </div>

            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">No</th>
                                <th class="px-6 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">Name</th>
                                <th class="px-6 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">IC</th>
                                <th class="px-6 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">Matric</th>
                                <th class="px-6 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">Course / Program</th>
                                <th class="px-6 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">Faculty</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach(array_slice($previewData, 0, 10) as $index => $row)
                                <tr class="hover:bg-gray-50/50 transition-colors {{ $index % 2 === 0 ? 'bg-white' : 'bg-gray-50/30' }}">
                                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $row['no'] }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $row['name'] }}</td>
                                    <td class="px-6 py-4 text-gray-500 whitespace-nowrap font-mono text-xs">{{ $row['ic'] }}</td>
                                    <td class="px-6 py-4 text-gray-500 whitespace-nowrap font-mono text-xs">{{ $row['matric'] }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $row['course'] }}</td>
                                    <td class="px-6 py-4 text-gray-600">
                                        <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                            {{ $row['faculty'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if(count($previewData) > 10)
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-center">
                        <p class="text-sm text-gray-500 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            Showing a preview of the first 10 records. Generate a file to view all {{ count($previewData) }} entries.
                        </p>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>