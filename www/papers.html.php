<?php

require_once __DIR__ . "/../lib/index.php";

$aiPapers = [
    [
        'doi'     => '10.48550/arXiv.1406.2661',
        'pdfUrl' => 'https://arxiv.org/pdf/1406.2661',
        'title'   => 'Generative Adversarial Networks',
        'authors' => 'Goodfellow et al.',
        'date'    => '2014-06-10',
    ],
    [
        'doi'     => '10.48550/arXiv.1412.6980',
        'pdfUrl' => 'https://arxiv.org/pdf/1412.6980',
        'title'   => 'Adam: A Method for Stochastic Optimization',
        'authors' => 'Kingma & Ba',
        'date'    => '2014-12-22',
    ],
    [
        'doi'     => '10.48550/arXiv.1512.03385',
        'pdfUrl' => 'https://arxiv.org/pdf/1512.03385',
        'title'   => 'Deep Residual Learning for Image Recognition',
        'authors' => 'He et al.',
        'date'    => '2015-12-10',
    ],
    [
        'doi'     => '10.48550/arXiv.1706.03762',
        'pdfUrl' => 'https://arxiv.org/pdf/1706.03762',
        'title'   => 'Attention Is All You Need',
        'authors' => 'Vaswani et al.',
        'date'    => '2017-06-12',
    ],
    [
        'doi'     => '10.48550/arXiv.1810.04805',
        'pdfUrl' => 'https://arxiv.org/pdf/1810.04805',
        'title'   => 'BERT: Pre-training of Deep Bidirectional Transformers for Language Understanding',
        'authors' => 'Devlin et al.',
        'date'    => '2018-10-11',
    ],
    [
        'doi'     => '10.48550/arXiv.2001.08361',
        'pdfUrl' => 'https://arxiv.org/pdf/2001.08361',
        'title'   => 'Scaling Laws for Neural Language Models',
        'authors' => 'Kaplan et al.',
        'date'    => '2020-01-23',
    ],
    [
        'doi'     => '10.48550/arXiv.2005.11401',
        'pdfUrl' => 'https://arxiv.org/pdf/2005.11401',
        'title'   => 'Retrieval-Augmented Generation for Knowledge-Intensive NLP Tasks',
        'authors' => 'Lewis et al.',
        'date'    => '2020-05-22',
    ],
    [
        'doi'     => '10.48550/arXiv.2005.14165',
        'pdfUrl' => 'https://arxiv.org/pdf/2005.14165',
        'title'   => 'Language Models are Few-Shot Learners',
        'authors' => 'Brown et al.',
        'date'    => '2020-05-28',
    ],
    [
        'doi'     => '10.48550/arXiv.2006.11239',
        'pdfUrl' => 'https://arxiv.org/pdf/2006.11239',
        'title'   => 'Denoising Diffusion Probabilistic Models',
        'authors' => 'Ho et al.',
        'date'    => '2020-06-19',
    ],
    [
        'doi'     => '10.48550/arXiv.2010.11929',
        'pdfUrl' => 'https://arxiv.org/pdf/2010.11929',
        'title'   => 'An Image is Worth 16x16 Words: Transformers for Image Recognition at Scale',
        'authors' => 'Dosovitskiy et al.',
        'date'    => '2020-10-22',
    ],
    [
        'doi'     => '10.48550/arXiv.2101.03961',
        'pdfUrl' => 'https://arxiv.org/pdf/2101.03961',
        'title'   => 'Switch Transformers: Scaling to Trillion Parameter Models with Simple and Efficient Sparsity',
        'authors' => 'Fedus et al.',
        'date'    => '2021-01-11',
    ],
    [
        'doi'     => '10.48550/arXiv.2103.00020',
        'pdfUrl' => 'https://arxiv.org/pdf/2103.00020',
        'title'   => 'Learning Transferable Visual Models From Natural Language Supervision',
        'authors' => 'Radford et al.',
        'date'    => '2021-02-26',
    ],
    [
        'doi'     => '10.48550/arXiv.2106.09685',
        'pdfUrl' => 'https://arxiv.org/pdf/2106.09685',
        'title'   => 'LoRA: Low-Rank Adaptation of Large Language Models',
        'authors' => 'Hu et al.',
        'date'    => '2021-06-17',
    ],
    [
        'doi'     => '10.48550/arXiv.2112.10752',
        'pdfUrl' => 'https://arxiv.org/pdf/2112.10752',
        'title'   => 'High-Resolution Image Synthesis with Latent Diffusion Models',
        'authors' => 'Rombach et al.',
        'date'    => '2021-12-20',
    ],
    [
        'doi'     => '10.48550/arXiv.2201.11903',
        'pdfUrl' => 'https://arxiv.org/pdf/2201.11903',
        'title'   => 'Chain-of-Thought Prompting Elicits Reasoning in Large Language Models',
        'authors' => 'Wei et al.',
        'date'    => '2022-01-28',
    ],
    [
        'doi'     => '10.48550/arXiv.2203.02155',
        'pdfUrl' => 'https://arxiv.org/pdf/2203.02155',
        'title'   => 'Training language models to follow instructions with human feedback',
        'authors' => 'Ouyang et al.',
        'date'    => '2022-03-04',
    ],
    [
        'doi'     => '10.48550/arXiv.2203.15556',
        'pdfUrl' => 'https://arxiv.org/pdf/2203.15556',
        'title'   => 'Training Compute-Optimal Large Language Models',
        'authors' => 'Hoffmann et al.',
        'date'    => '2022-03-29',
    ],
    [
        'doi'     => '10.48550/arXiv.2205.14135',
        'pdfUrl' => 'https://arxiv.org/pdf/2205.14135',
        'title'   => 'FlashAttention: Fast and Memory-Efficient Exact Attention with IO-Awareness',
        'authors' => 'Dao et al.',
        'date'    => '2022-05-27',
    ],
    [
        'doi'     => '10.48550/arXiv.2210.03629',
        'pdfUrl' => 'https://arxiv.org/pdf/2210.03629',
        'title'   => 'ReAct: Synergizing Reasoning and Acting in Language Models',
        'authors' => 'Yao et al.',
        'date'    => '2022-10-06',
    ],
    [
        'doi'     => '10.48550/arXiv.2212.08073',
        'pdfUrl' => 'https://arxiv.org/pdf/2212.08073',
        'title'   => 'Constitutional AI: Harmlessness from AI Feedback',
        'authors' => 'Bai et al.',
        'date'    => '2022-12-15',
    ],
    [
        'doi'     => '10.48550/arXiv.2302.13971',
        'pdfUrl' => 'https://arxiv.org/pdf/2302.13971',
        'title'   => 'LLaMA: Open and Efficient Foundation Language Models',
        'authors' => 'Touvron et al.',
        'date'    => '2023-02-27',
    ],
    [
        'doi'     => '10.48550/arXiv.2303.08774',
        'pdfUrl' => 'https://arxiv.org/pdf/2303.08774',
        'title'   => 'GPT-4 Technical Report',
        'authors' => 'OpenAI et al.',
        'date'    => '2023-03-15',
    ],
    [
        'doi'     => '10.48550/arXiv.2305.14314',
        'pdfUrl' => 'https://arxiv.org/pdf/2305.14314',
        'title'   => 'QLoRA: Efficient Finetuning of Quantized LLMs',
        'authors' => 'Dettmers et al.',
        'date'    => '2023-05-23',
    ],
    [
        'doi'     => '10.48550/arXiv.2305.18290',
        'pdfUrl' => 'https://arxiv.org/pdf/2305.18290',
        'title'   => 'Direct Preference Optimization: Your Language Model is Secretly a Reward Model',
        'authors' => 'Rafailov et al.',
        'date'    => '2023-05-29',
    ],
    [
        'doi'     => '10.48550/arXiv.2312.00752',
        'pdfUrl' => 'https://arxiv.org/pdf/2312.00752',
        'title'   => 'Mamba: Linear-Time Sequence Modeling with Selective State Spaces',
        'authors' => 'Gu & Dao',
        'date'    => '2023-12-01',
    ],
    [
        'doi'     => '10.48550/arXiv.2402.03300',
        'pdfUrl' => 'https://arxiv.org/pdf/2402.03300',
        'title'   => 'DeepSeekMath: Pushing the Limits of Mathematical Reasoning in Open Language Models',
        'authors' => 'Shao et al.',
        'date'    => '2024-02-05',
    ],
    [
        'doi'     => '10.48550/arXiv.2405.04434',
        'pdfUrl' => 'https://arxiv.org/pdf/2405.04434',
        'title'   => 'DeepSeek-V2: A Strong, Economical, and Efficient Mixture-of-Experts Language Model',
        'authors' => 'DeepSeek-AI et al.',
        'date'    => '2024-05-07',
    ],
    [
        'doi'     => '10.48550/arXiv.2412.19437',
        'pdfUrl' => 'https://arxiv.org/pdf/2412.19437',
        'title'   => 'DeepSeek-V3 Technical Report',
        'authors' => 'DeepSeek-AI et al.',
        'date'    => '2024-12-27',
    ],
    [
        'doi'     => '10.48550/arXiv.2501.12599',
        'pdfUrl' => 'https://arxiv.org/pdf/2501.12599',
        'title'   => 'Kimi k1.5: Scaling Reinforcement Learning with LLMs',
        'authors' => 'Kimi Team et al.',
        'date'    => '2025-01-22',
    ],
    [
        'doi'     => '10.48550/arXiv.2501.12948',
        'pdfUrl' => 'https://arxiv.org/pdf/2501.12948',
        'title'   => 'DeepSeek-R1: Incentivizing Reasoning Capability in LLMs via Reinforcement Learning',
        'authors' => 'DeepSeek-AI et al.',
        'date'    => '2025-01-22',
    ],
    [
        'doi'     => '10.48550/arXiv.2501.19393',
        'pdfUrl' => 'https://arxiv.org/pdf/2501.19393',
        'title'   => 's1: Simple test-time scaling',
        'authors' => 'Muennighoff et al.',
        'date'    => '2025-01-31',
    ],
    [
        'doi'     => '10.48550/arXiv.2502.16982',
        'pdfUrl' => 'https://arxiv.org/pdf/2502.16982',
        'title'   => 'Muon is Scalable for LLM Training',
        'authors' => 'Liu et al.',
        'date'    => '2025-02-24',
    ],
    [
        'doi'     => '10.48550/arXiv.2505.03335',
        'pdfUrl' => 'https://arxiv.org/pdf/2505.03335',
        'title'   => 'Absolute Zero: Reinforced Self-play Reasoning with Zero Data',
        'authors' => 'Zhao et al.',
        'date'    => '2025-05-06',
    ],
    [
        'doi'     => '10.48550/arXiv.2606.19348',
        'pdfUrl' => 'https://arxiv.org/pdf/2606.19348',
        'title'   => 'DeepSeek-V4: Towards Highly Efficient Million-Token Context Intelligence',
        'authors' => 'DeepSeek-AI et al.',
        'date'    => '2026-04-26',
    ],
    [
        'doi'     => '10.48550/arXiv.2610.29162',
        'pdfUrl' => 'https://arxiv.org/pdf/2610.29162',
        'title'   => 'Why is AI-generated language so hard to understand?',
        'authors' => 'Clark, Martin & Mahowald',
        'date'    => '2026-10-21',
    ],
];

$distributedSystemsPapers = [
    [
        'doi'     => '10.1145/361179.361202',
        'pdfUrl' => 'https://www.cs.utexas.edu/~EWD/ewd04xx/EWD426.PDF',
        'title'   => 'Self-stabilizing Systems in Spite of Distributed Control',
        'authors' => 'Dijkstra',
        'date'    => '1974-11',
    ],
    [
        'doi'     => '10.1145/359545.359563',
        'pdfUrl' => 'https://lamport.azurewebsites.net/pubs/time-clocks.pdf',
        'title'   => 'Time, Clocks, and the Ordering of Events in a Distributed System',
        'authors' => 'Lamport',
        'date'    => '1978-07',
    ],
    [
        'doi'     => '10.1145/357172.357176',
        'pdfUrl' => 'https://lamport.azurewebsites.net/pubs/byz.pdf',
        'title'   => 'The Byzantine Generals Problem',
        'authors' => 'Lamport, Shostak & Pease',
        'date'    => '1982-07',
    ],
    [
        'doi'     => '10.1145/214451.214456',
        'pdfUrl' => 'https://lamport.azurewebsites.net/pubs/chandy.pdf',
        'title'   => 'Distributed Snapshots: Determining Global States of Distributed Systems',
        'authors' => 'Chandy & Lamport',
        'date'    => '1985-02-01',
    ],
    [
        'doi'     => '10.1145/3149.214121',
        'pdfUrl' => 'https://groups.csail.mit.edu/tds/papers/Lynch/jacm85.pdf',
        'title'   => 'Impossibility of Distributed Consensus with One Faulty Process',
        'authors' => 'Fischer, Lynch & Paterson',
        'date'    => '1985-04',
    ],
    [
        'doi'     => '10.1145/41840.41841',
        'pdfUrl' => 'https://courses.grainger.illinois.edu/cs525/sp2015/Epidemic%20Algorithms.pdf',
        'title'   => 'Epidemic Algorithms for Replicated Database Maintenance',
        'authors' => 'Demers et al.',
        'date'    => '1987-12-01',
    ],
    [
        'doi'     => '10.1145/62546.62549',
        'title'   => 'Viewstamped Replication: A New Primary Copy Method to Support Highly-Available Distributed Systems',
        'authors' => 'Oki & Liskov',
        'date'    => '1988-01-01',
    ],
    [
        'doi'     => '10.1145/42282.42283',
        'pdfUrl' => 'https://groups.csail.mit.edu/tds/papers/Lynch/jacm88.pdf',
        'title'   => 'Consensus in the Presence of Partial Synchrony',
        'authors' => 'Dwork, Lynch & Stockmeyer',
        'date'    => '1988-04-01',
    ],
    [
        'doi'     => '10.1145/78969.78972',
        'pdfUrl' => 'https://cs.brown.edu/people/mph/HerlihyW90/p463-herlihy.pdf',
        'title'   => 'Linearizability: A Correctness Condition for Concurrent Objects',
        'authors' => 'Herlihy & Wing',
        'date'    => '1990-07',
    ],
    [
        'doi'     => '10.1145/98163.98167',
        'pdfUrl' => 'https://www.cs.cornell.edu/fbs/publications/SMSurvey.pdf',
        'title'   => 'Implementing Fault-Tolerant Services Using the State Machine Approach: A Tutorial',
        'authors' => 'Schneider',
        'date'    => '1990-12-01',
    ],
    [
        'doi'     => '10.1145/226643.226647',
        'pdfUrl' => 'https://courses.csail.mit.edu/6.852/08/papers/CT96-JACM.pdf',
        'title'   => 'Unreliable Failure Detectors for Reliable Distributed Systems',
        'authors' => 'Chandra & Toueg',
        'date'    => '1996-03',
    ],
    [
        'doi'     => '10.1145/279227.279229',
        'pdfUrl' => 'https://lamport.azurewebsites.net/pubs/lamport-paxos.pdf',
        'title'   => 'The Part-Time Parliament',
        'authors' => 'Lamport',
        'date'    => '1998-05',
    ],
    [
        'pdfUrl' => 'https://courses.cs.vt.edu/~cs5204/fall05-gback/papers/castro-osdi99.pdf',
        'title'   => 'Practical Byzantine Fault Tolerance',
        'authors' => 'Castro & Liskov',
        'date'    => '1999-02-22',
    ],
    [
        'doi'     => '10.1145/383059.383071',
        'pdfUrl' => 'https://pdos.csail.mit.edu/papers/chord:sigcomm01/chord_sigcomm.pdf',
        'title'   => 'Chord: A Scalable Peer-to-Peer Lookup Service for Internet Applications',
        'authors' => 'Stoica et al.',
        'date'    => '2001-08-27',
    ],
    [
        'doi'     => '10.1145/568425.568433',
        'pdfUrl' => 'https://www.microsoft.com/en-us/research/wp-content/uploads/2016/12/paxos-simple-Copy.pdf',
        'title'   => 'Paxos Made Simple',
        'authors' => 'Lamport',
        'date'    => '2001-12',
    ],
    [
        'doi'     => '10.1007/3-540-45748-8_5',
        'pdfUrl' => 'https://pdos.csail.mit.edu/~petar/papers/maymounkov-kademlia-lncs.pdf',
        'title'   => 'Kademlia: A Peer-to-Peer Information System Based on the XOR Metric',
        'authors' => 'Maymounkov & Mazières',
        'date'    => '2002-03-07',
    ],
    [
        'doi'     => '10.1145/564585.564601',
        'pdfUrl' => 'https://users.ece.cmu.edu/~adrian/731-sp04/readings/GL-cap.pdf',
        'title'   => 'Brewer\'s Conjecture and the Feasibility of Consistent, Available, Partition-Tolerant Web Services',
        'authors' => 'Gilbert & Lynch',
        'date'    => '2002-06',
    ],
    [
        'doi'     => '10.1145/945445.945450',
        'pdfUrl' => 'https://static.googleusercontent.com/media/research.google.com/en//archive/gfs-sosp2003.pdf',
        'title'   => 'The Google File System',
        'authors' => 'Ghemawat, Gobioff & Leung',
        'date'    => '2003-10-19',
    ],
    [
        'pdfUrl' => 'https://www.usenix.org/legacy/publications/library/proceedings/osdi04/tech/full_papers/dean/dean.pdf',
        'title'   => 'MapReduce: Simplified Data Processing on Large Clusters',
        'authors' => 'Dean & Ghemawat',
        'date'    => '2004-12-06',
    ],
    [
        'pdfUrl' => 'https://www.usenix.org/legacy/event/osdi06/tech/chang/chang.pdf',
        'title'   => 'Bigtable: A Distributed Storage System for Structured Data',
        'authors' => 'Chang et al.',
        'date'    => '2006-11-06',
    ],
    [
        'pdfUrl' => 'https://www.usenix.org/legacy/event/osdi06/tech/full_papers/burrows/burrows.pdf',
        'title'   => 'The Chubby Lock Service for Loosely-Coupled Distributed Systems',
        'authors' => 'Burrows',
        'date'    => '2006-11-06',
    ],
    [
        'pdfUrl' => 'https://www.usenix.org/legacy/event/osdi06/tech/full_papers/weil/weil.pdf',
        'title'   => 'Ceph: A Scalable, High-Performance Distributed File System',
        'authors' => 'Weil et al.',
        'date'    => '2006-11-06',
    ],
    [
        'doi'     => '10.1145/1294261.1294281',
        'pdfUrl' => 'https://www.allthingsdistributed.com/files/amazon-dynamo-sosp2007.pdf',
        'title'   => 'Dynamo: Amazon\'s Highly Available Key-value Store',
        'authors' => 'DeCandia et al.',
        'date'    => '2007-10-14',
    ],
    [
        'pdfUrl' => 'https://bitcoin.org/bitcoin.pdf',
        'title'   => 'Bitcoin: A Peer-to-Peer Electronic Cash System',
        'authors' => 'Nakamoto',
        'date'    => '2008-10-31',
    ],
    [
        'doi'     => '10.1145/1773912.1773922',
        'pdfUrl' => 'https://www.cs.cornell.edu/projects/ladis2009/papers/lakshman-ladis2009.pdf',
        'title'   => 'Cassandra: A Decentralized Structured Storage System',
        'authors' => 'Lakshman & Malik',
        'date'    => '2010-04-14',
    ],
    [
        'pdfUrl' => 'https://static.googleusercontent.com/media/research.google.com/en//archive/papers/dapper-2010-1.pdf',
        'title'   => 'Dapper, a Large-Scale Distributed Systems Tracing Infrastructure',
        'authors' => 'Sigelman et al.',
        'date'    => '2010-04',
    ],
    [
        'pdfUrl' => 'https://www.usenix.org/legacy/events/atc10/tech/full_papers/Hunt.pdf',
        'title'   => 'ZooKeeper: Wait-free Coordination for Internet-scale Systems',
        'authors' => 'Hunt et al.',
        'date'    => '2010-06-23',
    ],
    [
        'doi'     => '10.14778/1920841.1920886',
        'pdfUrl' => 'https://www.vldb.org/pvldb/vol3/R29.pdf',
        'title'   => 'Dremel: Interactive Analysis of Web-Scale Datasets',
        'authors' => 'Melnik et al.',
        'date'    => '2010-09',
    ],
    [
        'doi'     => '10.1007/978-3-642-24550-3_29',
        'pdfUrl' => 'https://inria.hal.science/inria-00555588v1/file/techreport.pdf',
        'title'   => 'Conflict-Free Replicated Data Types',
        'authors' => 'Shapiro et al.',
        'date'    => '2011-10-10',
    ],
    [
        'pdfUrl' => 'https://cwiki.apache.org/confluence/download/attachments/27822226/Kafka-netdb-06-2011.pdf',
        'title'   => 'Kafka: A Distributed Messaging System for Log Processing',
        'authors' => 'Kreps, Narkhede & Rao',
        'date'    => '2011-06-12',
    ],
    [
        'pdfUrl' => 'https://www.usenix.org/system/files/conference/nsdi12/nsdi12-final138.pdf',
        'title'   => 'Resilient Distributed Datasets: A Fault-Tolerant Abstraction for In-Memory Cluster Computing',
        'authors' => 'Zaharia et al.',
        'date'    => '2012-04-25',
    ],
    [
        'doi'     => '10.1145/2491245',
        'pdfUrl' => 'https://static.googleusercontent.com/media/research.google.com/en//archive/spanner-osdi2012.pdf',
        'title'   => 'Spanner: Google\'s Globally-Distributed Database',
        'authors' => 'Corbett et al.',
        'date'    => '2012-10-08',
    ],
    [
        'pdfUrl' => 'https://raft.github.io/raft.pdf',
        'title'   => 'In Search of an Understandable Consensus Algorithm',
        'authors' => 'Ongaro & Ousterhout',
        'date'    => '2014-06-19',
    ],
    [
        'doi'     => '10.1145/2741948.2741964',
        'pdfUrl' => 'https://static.googleusercontent.com/media/research.google.com/en//pubs/archive/43438.pdf',
        'title'   => 'Large-scale Cluster Management at Google with Borg',
        'authors' => 'Verma et al.',
        'date'    => '2015-04-17',
    ],
    [
        'doi'     => '10.48550/arXiv.1510.02037',
        'pdfUrl' => 'https://arxiv.org/pdf/1510.02037',
        'title'   => 'Bitcoin-NG: A Scalable Blockchain Protocol',
        'authors' => 'Eyal et al.',
        'date'    => '2015-10-07',
    ],
    [
        'doi'     => '10.1007/978-3-319-63688-7_12',
        'pdfUrl' => 'https://eprint.iacr.org/2016/889.pdf',
        'title'   => 'Ouroboros: A Provably Secure Proof-of-Stake Blockchain Protocol',
        'authors' => 'Kiayias et al.',
        'date'    => '2017-07-29',
    ],
    [
        'doi'     => '10.48550/arXiv.1803.05069',
        'pdfUrl' => 'https://arxiv.org/pdf/1803.05069',
        'title'   => 'HotStuff: BFT Consensus in the Lens of Blockchain',
        'authors' => 'Yin et al.',
        'date'    => '2018-03-13',
    ],
];

$uncategorized = [
    [
        'doi'     => '10.1112/plms/s2-42.1.230',
        'pdfUrl' => 'https://www.cs.virginia.edu/~robins/Turing_Paper_1936.pdf',
        'title'   => 'On Computable Numbers, with an Application to the Entscheidungsproblem',
        'authors' => 'Turing',
        'date'    => '1937',
    ],
    [
        'pdfUrl' => 'https://web.mit.edu/STS.035/www/PDFs/think.pdf',
        'title'   => 'As We May Think',
        'authors' => 'Bush',
        'date'    => '1945-07',
    ],
    [
        'doi'     => '10.1002/j.1538-7305.1948.tb01338.x',
        'pdfUrl' => 'https://people.math.harvard.edu/~ctm/home/text/others/shannon/entropy/entropy.pdf',
        'title'   => 'A Mathematical Theory of Communication',
        'authors' => 'Shannon',
        'date'    => '1948-07',
    ],
    [
        'doi'     => '10.1109/JRPROC.1952.273898',
        'pdfUrl' => 'https://compression.ru/download/articles/huff/huffman_1952_minimum-redundancy-codes.pdf',
        'title'   => 'A Method for the Construction of Minimum-Redundancy Codes',
        'authors' => 'Huffman',
        'date'    => '1952-09',
    ],
    [
        'doi'     => '10.1007/BF01386390',
        'pdfUrl' => 'https://ir.cwi.nl/pub/9256/9256D.pdf',
        'title'   => 'A Note on Two Problems in Connexion with Graphs',
        'authors' => 'Dijkstra',
        'date'    => '1959-12',
    ],
    [
        'doi'     => '10.1109/THFE2.1960.4503259',
        'pdfUrl' => 'https://worrydream.com/refs/Licklider_1960_-_Man-Computer_Symbiosis.pdf',
        'title'   => 'Man-Computer Symbiosis',
        'authors' => 'Licklider',
        'date'    => '1960-03',
    ],
    [
        'doi'     => '10.1145/367177.367199',
        'pdfUrl' => 'https://www-formal.stanford.edu/jmc/recursive.pdf',
        'title'   => 'Recursive Functions of Symbolic Expressions and Their Computation by Machine, Part I',
        'authors' => 'McCarthy',
        'date'    => '1960-04',
    ],
    [
        'doi'     => '10.1093/comjnl/5.1.10',
        'pdfUrl' => 'https://academic.oup.com/comjnl/article-pdf/5/1/10/1111445/050010.pdf',
        'title'   => 'Quicksort',
        'authors' => 'Hoare',
        'date'    => '1962-01',
    ],
    [
        'doi'     => '10.1145/362929.362947',
        'pdfUrl' => 'https://www.cs.utexas.edu/~EWD/ewd02xx/EWD215.PDF',
        'title'   => 'Go To Statement Considered Harmful',
        'authors' => 'Dijkstra',
        'date'    => '1968-03',
    ],
    [
        'pdfUrl' => 'https://ftp.zx.net.nz/pub/archive/ftp.digital.com/pub/compaq/SRC/publications/taylor/licklider-taylor.pdf',
        'title'   => 'The Computer as a Communication Device',
        'authors' => 'Licklider & Taylor',
        'date'    => '1968-04',
    ],
    [
        'doi'     => '10.1145/1476589.1476645',
        'pdfUrl' => 'https://archive.org/download/researchcenterfo00doug/researchcenterfo00doug.pdf',
        'title'   => 'A Research Center for Augmenting Human Intellect',
        'authors' => 'Engelbart & English',
        'date'    => '1968-12-09',
    ],
    [
        'doi'     => '10.1145/363235.363259',
        'pdfUrl' => 'https://www.cs.cmu.edu/~crary/819-f09/Hoare69.pdf',
        'title'   => 'An Axiomatic Basis for Computer Programming',
        'authors' => 'Hoare',
        'date'    => '1969-10',
    ],
    [
        'doi'     => '10.1145/362384.362685',
        'pdfUrl' => 'https://www.engineering.upenn.edu/~zives/03f/cis550/codd.pdf',
        'title'   => 'A Relational Model of Data for Large Shared Data Banks',
        'authors' => 'Codd',
        'date'    => '1970-06',
    ],
    [
        'doi'     => '10.1145/800157.805047',
        'pdfUrl' => 'https://www.cs.toronto.edu/~sacook/homepage/1971.pdf',
        'title'   => 'The Complexity of Theorem-Proving Procedures',
        'authors' => 'Cook',
        'date'    => '1971-05-03',
    ],
    [
        'doi'     => '10.1007/978-1-4684-2001-2_9',
        'pdfUrl' => 'https://cgi.di.uoa.gr/~sgk/teaching/grad/handouts/karp.pdf',
        'title'   => 'Reducibility Among Combinatorial Problems',
        'authors' => 'Karp',
        'date'    => '1972',
    ],
    [
        'doi'     => '10.1109/TCOM.1974.1092259',
        'pdfUrl' => 'https://www.cs.princeton.edu/courses/archive/fall06/cos561/papers/cerf74.pdf',
        'title'   => 'A Protocol for Packet Network Intercommunication',
        'authors' => 'Cerf & Kahn',
        'date'    => '1974-05',
    ],
    [
        'doi'     => '10.1145/361011.361061',
        'pdfUrl' => 'https://dl.acm.org/doi/pdf/10.1145/361011.361061',
        'title'   => 'The UNIX Time-Sharing System',
        'authors' => 'Ritchie & Thompson',
        'date'    => '1974-07',
    ],
    [
        'doi'     => '10.1109/TIT.1976.1055638',
        'pdfUrl' => 'https://ee.stanford.edu/~hellman/publications/24.pdf',
        'title'   => 'New Directions in Cryptography',
        'authors' => 'Diffie & Hellman',
        'date'    => '1976-11-30',
    ],
    [
        'doi'     => '10.1145/360248.360253',
        'pdfUrl' => 'https://dl.acm.org/doi/pdf/10.1145/360248.360253',
        'title'   => 'Ethernet: Distributed Packet Switching for Local Computer Networks',
        'authors' => 'Metcalfe & Boggs',
        'date'    => '1976-07',
    ],
    [
        'doi'     => '10.1109/C-M.1977.217672',
        'pdfUrl' => 'https://ieeexplore.ieee.org/stampPDF/getPDF.jsp?tp=&arnumber=1646405&ref=',
        'title'   => 'Personal Dynamic Media',
        'authors' => 'Kay & Goldberg',
        'date'    => '1977-03',
    ],
    [
        'doi'     => '10.1109/TIT.1977.1055714',
        'pdfUrl' => 'https://courses.cs.duke.edu/spring03/cps296.5/papers/ziv_lempel_1977_universal_algorithm.pdf',
        'title'   => 'A Universal Algorithm for Sequential Data Compression',
        'authors' => 'Ziv & Lempel',
        'date'    => '1977',
    ],
    [
        'doi'     => '10.1145/359340.359342',
        'pdfUrl' => 'https://people.csail.mit.edu/rivest/Rsapaper.pdf',
        'title'   => 'A Method for Obtaining Digital Signatures and Public-Key Cryptosystems',
        'authors' => 'Rivest, Shamir & Adleman',
        'date'    => '1978-02',
    ],
    [
        'doi'     => '10.1145/359460.359473',
        'pdfUrl' => 'https://dl.acm.org/doi/pdf/10.1145/359460.359473',
        'title'   => 'Secure Communications Over Insecure Channels',
        'authors' => 'Merkle',
        'date'    => '1978-04',
    ],
    [
        'doi'     => '10.1145/359576.359579',
        'pdfUrl' => 'https://worrydream.com/refs/Backus_1978_-_Can_Programming_Be_Liberated_from_the_von_Neumann_Style.pdf',
        'title'   => 'Can Programming Be Liberated from the von Neumann Style? A Functional Style and Its Algebra of Programs',
        'authors' => 'Backus',
        'date'    => '1978-08',
    ],
    [
        'doi'     => '10.1145/359576.359585',
        'pdfUrl' => 'https://www.cs.cmu.edu/~crary/819-f09/Hoare78.pdf',
        'title'   => 'Communicating Sequential Processes',
        'authors' => 'Hoare',
        'date'    => '1978-08',
    ],
    [
        'doi'     => '10.1145/359168.359176',
        'pdfUrl' => 'https://web.mit.edu/6.857/OldStuff/Fall03/ref/Shamir-HowToShareASecret.pdf',
        'title'   => 'How to Share a Secret',
        'authors' => 'Shamir',
        'date'    => '1979-11-01',
    ],
    [
        'doi'     => '10.1109/MC.1983.1654471',
        'pdfUrl' => 'https://www.cs.umd.edu/users/ben/papers/Shneiderman1983Direct.pdf',
        'title'   => 'Direct Manipulation: A Step Beyond Programming Languages',
        'authors' => 'Shneiderman',
        'date'    => '1983-08-01',
    ],
    [
        'doi'     => '10.1145/773379.806614',
        'pdfUrl' => 'https://www.microsoft.com/en-us/research/wp-content/uploads/2016/02/acrobat-17.pdf',
        'title'   => 'Hints for Computer System Design',
        'authors' => 'Lampson',
        'date'    => '1983-10-10',
    ],
    [
        'doi'     => '10.1145/358198.358210',
        'pdfUrl' => 'https://www.cs.cmu.edu/~rdriley/487/papers/Thompson_1984_ReflectionsonTrustingTrust.pdf',
        'title'   => 'Reflections on Trusting Trust',
        'authors' => 'Thompson',
        'date'    => '1984-08',
    ],
    [
        'doi'     => '10.1145/357401.357402',
        'pdfUrl' => 'https://web.mit.edu/Saltzer/www/publications/endtoend/endtoend.pdf',
        'title'   => 'End-to-End Arguments in System Design',
        'authors' => 'Saltzer et al.',
        'date'    => '1984-11',
    ],
    [
        'doi'     => '10.1109/MC.1987.1663532',
        'pdfUrl' => 'https://www.cs.unc.edu/techreports/86-020.pdf',
        'title'   => 'No Silver Bullet: Essence and Accidents of Software Engineering',
        'authors' => 'Brooks',
        'date'    => '1987-04',
    ],
    [
        'doi'     => '10.1093/comjnl/32.2.98',
        'pdfUrl' => 'https://www.cs.kent.ac.uk/people/staff/dat/miranda/whyfp90.pdf',
        'title'   => 'Why Functional Programming Matters',
        'authors' => 'Hughes',
        'date'    => '1989',
    ],
    [
        'doi'     => '10.1038/scientificamerican0991-94',
        'pdfUrl' => 'https://www.lri.fr/~mbl/Stanford/CS477/papers/Weiser-SciAm.pdf',
        'title'   => 'The Computer for the 21st Century',
        'authors' => 'Weiser',
        'date'    => '1991-09-01',
    ],
    [
        'doi'     => '10.1145/155360.155364',
        'pdfUrl' => 'https://dl.acm.org/doi/pdf/10.1145/155360.155364',
        'title'   => 'The Early History of Smalltalk',
        'authors' => 'Kay',
        'date'    => '1993-03-01',
    ],
    [
        'doi'     => '10.1016/S0169-7552(98)00110-X',
        'pdfUrl' => 'https://snap.stanford.edu/class/cs224w-readings/Brin98Anatomy.pdf',
        'title'   => 'The Anatomy of a Large-Scale Hypertextual Web Search Engine',
        'authors' => 'Brin & Page',
        'date'    => '1998-04',
    ],
    [
        'pdfUrl' => 'https://www.usenix.org/legacy/events/sec04/tech/full_papers/dingledine/dingledine.pdf',
        'title'   => 'Tor: The Second-Generation Onion Router',
        'authors' => 'Dingledine et al.',
        'date'    => '2004-08-13',
    ],
    [
        'doi'     => '10.1561/1900000002',
        'pdfUrl' => 'https://dsf.berkeley.edu/papers/fntdb07-architecture.pdf',
        'title'   => 'Architecture of a Database System',
        'authors' => 'Hellerstein et al.',
        'date'    => '2007',
    ],
    [
        'doi'     => '10.1145/2408776.2408794',
        'pdfUrl' => 'https://www.barroso.org/publications/TheTailAtScale.pdf',
        'title'   => 'The Tail at Scale',
        'authors' => 'Dean & Barroso',
        'date'    => '2013-02',
    ],
    [
        'doi'     => '10.48550/arXiv.1801.01203',
        'pdfUrl' => 'https://arxiv.org/pdf/1801.01203',
        'title'   => 'Spectre Attacks: Exploiting Speculative Execution',
        'authors' => 'Kocher et al.',
        'date'    => '2018-01-03',
    ],
    [
        'doi'     => '10.48550/arXiv.1801.01207',
        'pdfUrl' => 'https://arxiv.org/pdf/1801.01207',
        'title'   => 'Meltdown: Reading Kernel Memory from User Space',
        'authors' => 'Lipp et al.',
        'date'    => '2018-08-15',
    ],
];

function paper_compare(array $left, array $right): int
{
    $dateOrder = strcmp($right['date'], $left['date']);

    return $dateOrder !== 0
        ? $dateOrder
        : strcasecmp($left['title'], $right['title']);
}

function paper_doi(array $paper): ?string
{
    $doi = $paper['doi'] ?? null;

    return is_string($doi) && $doi !== '' ? $doi : null;
}

function paper_doi_url(array $paper): ?string
{
    $doi = paper_doi($paper);

    return $doi === null ? null : 'https://doi.org/' . $doi;
}

function paper_link_url(array $paper): ?string
{
    $pdfUrl = $paper['pdfUrl'] ?? null;

    if (is_string($pdfUrl) && $pdfUrl !== '') {
        return $pdfUrl;
    }

    return paper_doi_url($paper);
}

$paperLists = [
    'Artificial Intelligence (LLMs)' => $aiPapers,
    'Distributed Systems' => $distributedSystemsPapers,
    'Uncategorized (random)' => $uncategorized,
];

foreach ($paperLists as $topic => $papers) {
    usort($papers, 'paper_compare');
    $paperLists[$topic] = $papers;
}

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paper Lists</title>

    <link rel="stylesheet" href="style.css">

    <style>
        body {
            max-width: 120ch;
        }

        .paper-section + .paper-section {
            margin-top: 3rem;
        }

        .paper-list th,
        .paper-list td {
            padding: 0.25rem 1rem 0.25rem 0;
        }

        .paper-list time {
            white-space: nowrap;
        }

        .paper-doi {
            display: block;
        }
    </style>
</head>
<body>
    <h1>Paper Lists</h1>
    <p>
        This page collects papers that I have come across and considered to be
        “worth a read”, grouped by topic. It is primarily a link list that I use
        for myself, but I hope you find something useful here too.
    </p>

    <h2>Table of Contents</h2>
    <ul>
        <?php foreach ($paperLists as $topic => $papers): ?>
            <li>
                <a href="#<?= h(make_id($topic)) ?>"><?= h($topic) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>

    <?php foreach ($paperLists as $topic => $papers): ?>
        <?php $sectionId = make_id($topic); ?>
        <section class="paper-section" aria-labelledby="<?= h($sectionId) ?>">
            <h2 id="<?= h($sectionId) ?>"><?= h($topic) ?></h2>

            <table class="paper-list">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Paper</th>
                        <th>Authors</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($papers as $paper): ?>
                        <?php
                        $linkUrl = paper_link_url($paper);
                        $doi = paper_doi($paper);
                        $doiUrl = paper_doi_url($paper);
                        ?>
                        <tr>
                            <td>
                                <time datetime="<?= h($paper['date']) ?>">
                                    <?= h($paper['date']) ?>
                                </time>
                            </td>
                            <td>
                                <?php if ($linkUrl !== null): ?>
                                    <a
                                        href="<?= h($linkUrl) ?>"
                                        rel="noopener noreferrer"
                                    >
                                        <?= h($paper['title']) ?>
                                    </a>
                                <?php else: ?>
                                    <?= h($paper['title']) ?>
                                <?php endif; ?>

                                <?php if ($doiUrl !== null): ?>
                                    <small class="paper-doi">
                                        DOI:
                                        <a
                                            href="<?= h($doiUrl) ?>"
                                            rel="noopener noreferrer"
                                        ><?= h($doi) ?></a>
                                    </small>
                                <?php endif; ?>
                            </td>
                            <td><?= h($paper['authors']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    <?php endforeach; ?>
</body>
</html>
