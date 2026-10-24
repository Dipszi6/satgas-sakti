@props(['html'])

<div
    class="text-[14px] leading-7 text-[#2b3a38]
    [&_h1]:mt-8 [&_h1]:text-[20px] [&_h1]:font-semibold [&_h1]:text-[#12282A]
    [&_h2]:mt-8 [&_h2]:text-[20px] [&_h2]:font-semibold [&_h2]:text-[#12282A]
    [&_h3]:mt-6 [&_h3]:text-[16px] [&_h3]:font-semibold [&_h3]:text-[#12282A]
    [&_p]:mt-3
    [&_ul]:mt-3 [&_ul]:list-disc [&_ul]:pl-6 [&_ol]:mt-3 [&_ol]:list-decimal [&_ol]:pl-6
    [&_li]:mt-1.5 [&_li]:pl-1 [&_li::marker]:text-[#17665E]
    [&_blockquote]:mt-5 [&_blockquote]:rounded-lg [&_blockquote]:border [&_blockquote]:border-[#CFE7E1] [&_blockquote]:bg-[#E4F1EE] [&_blockquote]:px-4 [&_blockquote]:py-3 [&_blockquote]:text-[13px] [&_blockquote_p]:mt-0
    [&_a]:text-[#17665E] [&_a]:underline [&_strong]:font-semibold [&_hr]:my-6 [&_hr]:border-[#e6ecea] [&>*:first-child]:mt-0">
    {!! $html !!}
</div>
