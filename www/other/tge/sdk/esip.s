	.text
	.file	"tge-externref.invoke.s"
	.tabletype	tge_externref_refs, externref
tge_externref_refs:

	.functype	tge_externref_import_invoke0 (externref, i32, i32, i32, i32) -> (externref, externref, i32)
	.import_module	tge_externref_import_invoke0, tge_externref
	.import_name	tge_externref_import_invoke0, invoke0
	.functype	tge_externref_import_invoke1 (externref, i32, i32, i32, i32, externref) -> (externref, externref, i32)
	.import_module	tge_externref_import_invoke1, tge_externref
	.import_name	tge_externref_import_invoke1, invoke1
	.functype	tge_externref_import_invoke2 (externref, i32, i32, i32, i32, externref, externref) -> (externref, externref, i32)
	.import_module	tge_externref_import_invoke2, tge_externref
	.import_name	tge_externref_import_invoke2, invoke2

	.functype	tge_externref_store_ref (externref, i32) -> (i32)
	.functype	tge_externref_invoke0 (i32, i32, i32, i32, i32, i32) -> (i32)
	.functype	tge_externref_invoke1 (i32, i32, i32, i32, i32, i32, i32) -> (i32)
	.functype	tge_externref_invoke2 (i32, i32, i32, i32, i32, i32, i32, i32) -> (i32)

	.section	.text.tge_externref_store_ref,"",@
	.hidden	tge_externref_store_ref
	.globl	tge_externref_store_ref
	.type	tge_externref_store_ref,@function
tge_externref_store_ref:
	.functype	tge_externref_store_ref (externref, i32) -> (i32)
	.local  	i32, i32
	block
	local.get	1
	br_if  	0
	i32.const	0
	return
	end_block
	block
	local.get	0
	ref.is_null
	i32.eqz
	br_if  	0
	local.get	1
	i32.const	0
	i32.store	0
	i32.const	0
	return
	end_block
	i32.const	0
	i32.load	tge_externref_free_hint
	local.set	2
	table.size	tge_externref_refs
	local.set	3
	block
	loop
	local.get	2
	local.get	3
	i32.ge_u
	br_if	1
	local.get	2
	table.get	tge_externref_refs
	ref.is_null
	if
	local.get	2
	local.get	0
	table.set	tge_externref_refs
	i32.const	0
	local.get	2
	i32.const	1
	i32.add
	i32.store	tge_externref_free_hint
	local.get	1
	local.get	2
	i32.const	1
	i32.add
	i32.store	0
	i32.const	0
	return
	end_if
	local.get	2
	i32.const	1
	i32.add
	local.set	2
	br	0
	end_loop
	end_block
	local.get	0
	i32.const	1
	table.grow	tge_externref_refs
	local.set	2
	local.get	2
	i32.const	-1
	i32.eq
	if
	i32.const	-4
	return
	end_if
	local.get	2
	i32.const	1
	i32.add
	local.set	3
	i32.const	0
	local.get	3
	i32.store	tge_externref_free_hint
	local.get	1
	local.get	3
	i32.store	0
	i32.const	0
	return
	end_function

	.section	.text.tge_externref_invoke0,"",@
	.hidden	tge_externref_invoke0
	.globl	tge_externref_invoke0
	.type	tge_externref_invoke0,@function
tge_externref_invoke0:
	.functype	tge_externref_invoke0 (i32, i32, i32, i32, i32, i32) -> (i32)
	.local  	i32, externref, externref, externref, i32
	ref.null_extern
	local.set	7
	block
	local.get	0
	i32.eqz
	br_if  	0
	local.get	0
	i32.const	1
	i32.sub
	table.get	tge_externref_refs
	local.set	7
	end_block
	local.get	7
	local.get	1
	local.get	2
	local.get	3
	local.get	4
	call	tge_externref_import_invoke0
	local.set	6
	local.set	9
	local.set	8
	block
	local.get	6
	i32.eqz
	br_if  	0
	local.get	6
	return
	end_block
	local.get	8
	local.get	5
	call	tge_externref_store_ref
	local.set	10
	local.get	10
	return
	end_function

	.section	.text.tge_externref_invoke1,"",@
	.hidden	tge_externref_invoke1
	.globl	tge_externref_invoke1
	.type	tge_externref_invoke1,@function
tge_externref_invoke1:
	.functype	tge_externref_invoke1 (i32, i32, i32, i32, i32, i32, i32) -> (i32)
	.local  	i32, externref, externref, externref, externref, i32
	ref.null_extern
	local.set	8
	block
	local.get	0
	i32.eqz
	br_if  	0
	local.get	0
	i32.const	1
	i32.sub
	table.get	tge_externref_refs
	local.set	8
	end_block
	ref.null_extern
	local.set	9
	block
	local.get	5
	i32.eqz
	br_if  	0
	local.get	5
	i32.const	1
	i32.sub
	table.get	tge_externref_refs
	local.set	9
	end_block
	local.get	8
	local.get	1
	local.get	2
	local.get	3
	local.get	4
	local.get	9
	call	tge_externref_import_invoke1
	local.set	7
	local.set	11
	local.set	10
	block
	local.get	7
	i32.eqz
	br_if  	0
	local.get	7
	return
	end_block
	local.get	10
	local.get	6
	call	tge_externref_store_ref
	local.set	12
	local.get	12
	return
	end_function



	.section	.text.tge_externref_invoke2,"",@
	.hidden	tge_externref_invoke2
	.globl	tge_externref_invoke2
	.type	tge_externref_invoke2,@function
tge_externref_invoke2:
	.functype	tge_externref_invoke2 (i32, i32, i32, i32, i32, i32, i32, i32) -> (i32)
	.local  	i32, externref, externref, externref, externref, externref, i32
	ref.null_extern
	local.set	9
	block
	local.get	0
	i32.eqz
	br_if  	0
	local.get	0
	i32.const	1
	i32.sub
	table.get	tge_externref_refs
	local.set	9
	end_block
	ref.null_extern
	local.set	10
	block
	local.get	5
	i32.eqz
	br_if  	0
	local.get	5
	i32.const	1
	i32.sub
	table.get	tge_externref_refs
	local.set	10
	end_block
	ref.null_extern
	local.set	11
	block
	local.get	6
	i32.eqz
	br_if  	0
	local.get	6
	i32.const	1
	i32.sub
	table.get	tge_externref_refs
	local.set	11
	end_block
	local.get	9
	local.get	1
	local.get	2
	local.get	3
	local.get	4
	local.get	10
	local.get	11
	call	tge_externref_import_invoke2
	local.set	8
	local.set	13
	local.set	12
	block
	local.get	8
	i32.eqz
	br_if  	0
	local.get	8
	return
	end_block
	local.get	12
	local.get	7
	call	tge_externref_store_ref
	local.set	14
	local.get	14
	return
	end_function

	.section	.text.tge_externref_clear_ref,"",@
	.hidden	tge_externref_clear_ref
	.globl	tge_externref_clear_ref
	.type	tge_externref_clear_ref,@function
tge_externref_clear_ref:
	.functype	tge_externref_clear_ref (i32) -> ()
	.local	i32
	block
	local.get	0
	i32.eqz
	br_if	0
	local.get	0
	i32.const	1
	i32.sub
	local.tee	1
	ref.null_extern
	table.set	tge_externref_refs
	i32.const	0
	i32.load	tge_externref_free_hint
	local.get	1
	i32.gt_u
	if
	i32.const	0
	local.get	1
	i32.store	tge_externref_free_hint
	end_if
	end_block
	return
	end_function

	.hidden	tge_externref_free_hint
	.type	tge_externref_free_hint,@object
	.section	.bss.tge_externref_free_hint,"",@
	.globl	tge_externref_free_hint
	.p2align	2, 0x0
tge_externref_free_hint:
	.int32	0
	.size	tge_externref_free_hint, 4

	.section	.custom_section.target_features,"",@
	.int8	2
	.int8	43
	.int8	10
	.ascii	"multivalue"
	.int8	43
	.int8	15
	.ascii	"reference-types"
